<?php

namespace Tests\Feature;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Filament\Resources\Pages\ListEnquiryRecords;
use App\Filament\Resources\Pages\ManageAlbums;
use App\Filament\Resources\Pages\ManageIntakes;
use App\Filament\Resources\Pages\ManageSiteSettings;
use App\Filament\Resources\Pages\ReviewAdmission;
use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\Intake;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class StaffWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_panel_roles_separate_staff_queues_and_content_management(): void
    {
        $admission = $this->submission(SubmissionKind::Admission);
        $teacher = $this->submission(SubmissionKind::Recruitment);
        $admissions = User::factory()->create(['staff_role' => StaffRole::Admissions]);
        $recruiter = User::factory()->create(['staff_role' => StaffRole::Recruiter]);
        $editor = User::factory()->create(['staff_role' => StaffRole::Editor]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admissions)->get('/admin/admissions')->assertOk()->assertSee($admission->reference)->assertDontSee($teacher->reference);
        $this->get('/admin/admissions/'.$teacher->id)->assertNotFound();
        $this->get('/admin/enquiries')->assertOk();
        $this->get('/admin/intakes')->assertOk();
        $this->get('/admin/intake-classes')->assertOk();
        $this->get('/admin/vacancies')->assertForbidden();
        $this->get('/admin/site-settings')->assertForbidden();
        $this->get('/admin/analytics')->assertOk()->assertSee('Monthly totals');

        $this->actingAs($recruiter)->get('/admin/vacancies')->assertOk();
        $this->get('/admin/teacher-applications/'.$teacher->id)->assertOk()->assertSee($teacher->reference);
        $this->get('/admin/admissions')->assertForbidden();
        $this->get('/admin/enquiries')->assertForbidden();
        $this->get('/admin/analytics')->assertForbidden();

        $this->actingAs($editor)->get('/admin/articles')->assertOk();
        $this->get('/admin/gallery-albums')->assertOk();
        $this->get('/admin/teacher-applications')->assertForbidden();

        $this->get('/admin/mail-log')->assertForbidden();
        $this->actingAs($admin)->get('/admin/site-settings')->assertOk()->assertSee('Save Settings');
        $this->get('/admin/mail-log')->assertOk()->assertSee('Mail Log');
        $this->get('/admin/site-settings')->assertSee('Open Mail Log');
        $this->get('/admin')->assertOk()->assertSee('Quick Add')->assertSee('aria-label="Log out"', false)->assertSee('type="search"', false);
        $this->get('/admin/admissions/'.$admission->id)->assertOk();
        $this->get('/admin/teacher-applications/'.$teacher->id)->assertOk();
    }

    public function test_staff_changes_and_notes_record_actor_and_status_history(): void
    {
        $submission = $this->submission(SubmissionKind::Admission);
        $staff = User::factory()->create(['staff_role' => StaffRole::Admissions]);
        $this->actingAs($staff);

        Livewire::test(ReviewAdmission::class, ['record' => $submission->id])
            ->callAction('changeStatus', ['status' => 'shortlisted'])
            ->assertHasActionErrors(['status']);
        Livewire::test(ReviewAdmission::class, ['record' => $submission->id])
            ->callAction('changeStatus', ['status' => 'in_review', 'note' => 'Synthetic review'])
            ->assertHasNoActionErrors();
        Livewire::test(ReviewAdmission::class, ['record' => $submission->id])
            ->callAction('addNote', ['note' => 'Synthetic follow-up'])
            ->assertHasNoActionErrors();

        $this->assertSame('in_review', $submission->fresh()->status);
        $this->assertDatabaseHas('submission_events', [
            'submission_id' => $submission->id, 'user_id' => $staff->id,
            'from_status' => 'received', 'to_status' => 'in_review', 'note' => 'Synthetic review',
        ]);
        $this->assertDatabaseHas('submission_events', [
            'submission_id' => $submission->id, 'user_id' => $staff->id,
            'from_status' => null, 'to_status' => null, 'note' => 'Synthetic follow-up',
        ]);
    }

    public function test_enquiries_open_in_modal_and_can_be_updated_and_removed(): void
    {
        $enquiry = $this->submission(SubmissionKind::Enquiry);
        $enquiry->update(['message' => 'Synthetic message visible in the modal']);
        $this->actingAs(User::factory()->create(['staff_role' => StaffRole::Admissions]));
        $this->get('/admin/enquiries?tableAction=view&tableActionRecord='.$enquiry->id)
            ->assertOk()->assertSee('wire:init="mountDefaultActions"', false);
        $linkedModal = Livewire::withQueryParams(['tableAction' => 'view', 'tableActionRecord' => (string) $enquiry->id])
            ->test(ListEnquiryRecords::class)->call('mountDefaultActions');
        $this->assertStringContainsString($enquiry->message, $linkedModal->html().json_encode($linkedModal->effects));

        $modal = Livewire::test(ListEnquiryRecords::class)
            ->mountAction(TestAction::make('view')->table($enquiry))
            ->assertActionMounted(TestAction::make('view')->table($enquiry));
        $this->assertStringContainsString($enquiry->message, $modal->html().json_encode($modal->effects));
        Livewire::test(ListEnquiryRecords::class)
            ->callAction(TestAction::make('edit')->table($enquiry), ['status' => 'responded'])
            ->assertHasNoActionErrors();
        $this->assertSame('responded', $enquiry->fresh()->status);

        Livewire::test(ListEnquiryRecords::class)
            ->callAction(TestAction::make('delete')->table($enquiry))
            ->assertHasNoActionErrors();
        $this->assertSoftDeleted('submissions', ['id' => $enquiry->id]);
    }

    public function test_notification_read_status_is_per_staff_user_and_respects_permissions(): void
    {
        $enquiry = $this->submission(SubmissionKind::Enquiry);
        $teacher = $this->submission(SubmissionKind::Recruitment);
        $url = route('staff.notifications');
        $first = User::factory()->create(['staff_role' => StaffRole::Admissions]);
        $second = User::factory()->create(['staff_role' => StaffRole::Admissions]);

        $this->postJson($url, ['through' => $teacher->id])->assertUnauthorized();
        $this->actingAs($first)->postJson($url, ['through' => $teacher->id])->assertOk()->assertJson(['unread' => 0]);
        $this->assertDatabaseHas('submission_notification_reads', ['user_id' => $first->id, 'submission_id' => $enquiry->id]);
        $this->assertDatabaseMissing('submission_notification_reads', ['user_id' => $first->id, 'submission_id' => $teacher->id]);
        $this->assertDatabaseMissing('submission_notification_reads', ['user_id' => $second->id, 'submission_id' => $enquiry->id]);
        $this->postJson($url, ['unread' => $teacher->id])->assertNotFound();
        $this->postJson($url, ['unread' => $enquiry->id])->assertOk()->assertJson(['unread' => 1]);
    }

    public function test_filament_persists_intake_dates_as_utc_from_kampala(): void
    {
        $this->actingAs(User::factory()->create(['staff_role' => StaffRole::Admissions]));
        Livewire::test(ManageIntakes::class)->callAction(TestAction::make('create'), [
            'academic_year' => '2027', 'term' => 'Synthetic term', 'state' => 'published',
            'opens_at' => '2027-01-18 12:00:00', 'closes_at' => '2027-01-18 18:00:00',
        ])->assertHasNoActionErrors();

        $intake = Intake::sole();
        $this->assertSame('2027-01-18 09:00:00', $intake->getRawOriginal('opens_at'));
        $this->assertSame('2027-01-18 15:00:00', $intake->getRawOriginal('closes_at'));
    }

    public function test_publication_and_sitemap_exclude_drafts_future_news_and_unapproved_albums(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['site.indexable' => true]);
        Storage::fake('local');
        Storage::disk('local')->put('gallery/test.png', 'synthetic fixture');
        Storage::disk('local')->put('news/test.webp', 'synthetic fixture');

        $news = Article::create([
            'title' => 'Synthetic news', 'slug' => 'synthetic-news', 'description' => 'Test summary',
            'body' => '<strong>Escaped article</strong>', 'state' => 'draft', 'published_at' => now()->subDay(),
            'image' => 'news/test.webp', 'image_alt' => 'Synthetic cover', 'image_approved' => true,
        ]);
        $album = GalleryAlbum::create([
            'title' => 'Synthetic album', 'slug' => 'synthetic-album', 'description' => 'Test album',
            'images' => [['file' => 'gallery/test.png', 'alt' => 'Synthetic image']],
            'state' => 'published', 'photos_approved' => false,
        ]);
        $this->get('/news/synthetic-news')->assertNotFound();
        $this->get('/gallery/synthetic-album/photos/0')->assertNotFound();
        $this->get('/news/synthetic-news/image')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/news/synthetic-news')->assertDontSee('/gallery/synthetic-album');

        $news->update(['state' => 'published', 'published_at' => now()->addDay()]);
        $this->get('/news/synthetic-news')->assertNotFound();
        $news->update(['published_at' => now()->subDay()]);
        $album->update(['photos_approved' => true]);
        $this->get('/news/synthetic-news')->assertOk()->assertSee('<strong>Escaped article</strong>');
        $this->get('/news/synthetic-news/image')->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get('/school-life')->assertSee('Synthetic cover')->assertSee('Synthetic news');
        $news->update(['image_approved' => false]);
        $this->get('/news/synthetic-news/image')->assertNotFound();
        $this->get('/news')->assertDontSee('Synthetic cover')->assertSee('Synthetic news');
        $this->get('/gallery/synthetic-album')->assertMovedPermanently()->assertRedirect('/school-life#album-synthetic-album');
        $this->get('/school-life')->assertOk()->assertSee('Synthetic image');
        $this->get('/gallery/synthetic-album/photos/0')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/sitemap.xml')->assertSee('/news/synthetic-news')->assertSee('/school-life')->assertDontSee('/gallery/synthetic-album');

        $news->update(['preview_only' => true, 'image_approved' => true]);
        $album->update(['preview_only' => true]);
        $this->get('/news/synthetic-news')->assertNotFound();
        $this->get('/news/synthetic-news/image')->assertNotFound();
        $this->get('/gallery/synthetic-album/photos/0')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/news/synthetic-news');
        $album->update(['state' => 'draft', 'preview_only' => false]);
        $this->get('/gallery/synthetic-album/photos/0')->assertNotFound();
    }

    public function test_admin_contact_settings_appear_on_the_public_site(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ManageSiteSettings::class)
            ->assertFormSet(['phone' => config('site.phone'), 'email' => config('site.email'), 'address' => config('site.address')])
            ->fillForm([
                'phone' => '+256 700 123 456',
                'email' => 'office@example.test',
                'address' => 'Synthetic street address',
                'location' => 'Synthetic district',
                'map_query' => '0.123, 32.456',
                'admission_recipient' => 'admissions@example.test',
            ])->call('save')->assertHasNoFormErrors();

        $this->get('/contact')->assertOk()->assertSee('office@example.test')->assertSee('Synthetic street address')
            ->assertSee('Synthetic district')->assertSee('q=0.123%2C+32.456');
        $this->get('/admissions')->assertOk()->assertSee('Synthetic street address')->assertSee('Synthetic district');
        $this->assertSame('admissions@example.test', SiteSetting::findOrFail(1)->admission_recipient);
    }

    public function test_admin_can_approve_live_collection_in_settings(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $settings = SiteSetting::findOrFail(1);
        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['forms_enabled' => true, 'privacy_notice' => ''])
            ->call('save')
            ->assertHasFormErrors(['privacy_notice']);

        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['forms_enabled' => true, 'privacy_notice' => 'Synthetic school-approved wording.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($settings->fresh()->forms_enabled);
        $this->assertSame('Synthetic school-approved wording.', $settings->fresh()->privacy_notice);
    }

    public function test_editor_can_upload_a_private_photo_and_publish_an_approved_album(): void
    {
        $this->actingAs(User::factory()->create(['staff_role' => StaffRole::Editor]));
        Storage::fake('local');
        Livewire::test(ManageAlbums::class)->callAction(TestAction::make('create'), [
            'title' => 'Synthetic activity', 'slug' => 'synthetic-activity', 'description' => 'School life test.',
            'state' => 'published', 'photos_approved' => true, 'images' => [[
                'file' => [UploadedFile::fake()->image('synthetic.png')],
                'alt' => 'Synthetic album image',
            ]],
        ])->assertHasNoActionErrors();

        $album = GalleryAlbum::sole();
        Storage::disk('local')->assertExists(array_values($album->images)[0]['file']);
        $this->get('/gallery/synthetic-activity/photos/0')->assertOk();

        $album->update(['state' => 'draft']);
        $this->get('/gallery/synthetic-activity/photos/0')->assertNotFound();
        $staffImage = route('staff.gallery.image', ['album' => $album, 'index' => 0]);
        $this->get($staffImage)->assertOk()->assertHeader('Cache-Control', 'no-store, private');
        $this->actingAs(User::factory()->create(['staff_role' => StaffRole::Admissions]))->get($staffImage)->assertForbidden();
    }

    private function submission(SubmissionKind $kind): Submission
    {
        return Submission::create([
            'kind' => $kind, 'reference' => Str::random(18), 'request_key' => Str::uuid(),
            'status' => 'received', 'name' => 'Synthetic record', 'phone' => '0700123456',
            'privacy_notice' => 'Synthetic test notice',
        ]);
    }
}
