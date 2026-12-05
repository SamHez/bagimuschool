<?php

namespace Tests\Feature;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Models\Intake;
use App\Models\IntakeClass;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    private const DETAILS = [
        'name' => 'Synthetic Adult',
        'phone' => '+256 700 123 456',
        'email' => 'synthetic@example.test',
        'privacy' => '1',
    ];

    private const LEARNER = [
        'first_name' => 'Synthetic', 'surname' => 'Pupil', 'sex' => 'Female',
        'nationality' => 'Ugandan', 'date_of_birth' => '2021-01-10', 'district_of_birth' => 'Wakiso',
        'signed_as' => 'Parent', 'former_schools' => 'Synthetic Former School',
        'learner_nin' => 'SYNTHETIC-NIN',
    ];

    private const BIOGRAPHY = [
        'nationality' => 'Ugandan', 'address' => 'Wakiso',
        'qualifications' => 'Synthetic qualification', 'experience' => 'Synthetic experience',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admission_has_review_private_receipt_and_idempotent_submission(): void
    {
        $this->fakeTurnstile('admission');
        $class = $this->intakeClass();
        $path = '/admissions/apply';
        $this->get('/admissions')->assertSee('/admissions/apply?class='.$class->id)
            ->assertSee('School requirements and rules')->assertSee('2024 admissions pack')
            ->assertSee('For resident pupils')->assertSee('Confirm the current fees');
        $this->get($path.'?class='.$class->id)->assertSee('value="'.$class->id.'" selected', false)
            ->assertDontSee('class="page-top"', false)->assertSee('aria-current="step"', false);
        $token = $this->formToken($path);
        $data = [
            ...self::DETAILS, ...self::LEARNER, 'selection' => $class->id,
            'guardian_declaration' => '1', 'submission_token' => $token,
        ];

        $review = $this->post($path, [...$data, 'intent' => 'review'])
            ->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('Review your application')->assertSee('Synthetic Former School')->assertDontSee('SYNTHETIC-NIN')->assertDontSee('class="page-top"', false)
            ->assertSee('data-action="admission"', false);
        Http::assertNothingSent();
        $this->assertDatabaseCount('submissions', 0);

        $this->post($path, [...$data, 'intent' => 'submit'])->assertSessionHasErrors('cf-turnstile-response');
        preg_match('/name="review_identifiers" value="([^"]+)"/', $review->getContent(), $sealed);
        unset($data['learner_nin']);
        $submit = [...$data, 'review_identifiers' => $sealed[1], 'intent' => 'submit', 'cf-turnstile-response' => 'test-token'];
        $this->post($path, $submit)->assertStatus(303)->assertRedirect('/submission/received');
        $saved = Submission::sole();
        $this->assertSame(SubmissionKind::Admission, $saved->kind);
        $this->assertSame('Primary 1', $saved->class_label);
        $this->assertSame('SYNTHETIC-NIN', $saved->profile['learner_nin']);
        $this->assertStringNotContainsString('SYNTHETIC-NIN', $saved->getRawOriginal('profile'));
        $this->get('/submission/received')->assertOk()->assertSee($saved->reference)->assertDontSee('Synthetic Pupil')->assertDontSee('class="page-top"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertHeader('Cache-Control', 'no-store, private');
        $this->post($path, $submit)->assertStatus(303);
        $this->assertDatabaseCount('submissions', 1);
        $this->assertDatabaseCount('submission_events', 1);
        $this->assertDatabaseCount('jobs', 1);
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $saved->id, 'purpose' => 'applicant', 'status' => 'queued']);
        Http::assertSentCount(1);

        session()->flush();
        $this->withCookie(config('session.cookie'), str_repeat('x', 40));
        $this->get('/submission/received')->assertNotFound();
        $this->post($path, $submit)->assertSessionHasErrors('submission_token');
    }

    public function test_all_school_classes_are_available_in_stage_order(): void
    {
        $class = $this->intakeClass();
        $class->update(['available' => false]);
        $class->intake->update(['term' => 'January Intake']);
        $migration = require database_path('migrations/2026_12_04_000002_complete_january_intake_classes.php');
        $migration->up();
        $migration->up();

        $this->get('/admissions/apply')->assertSeeInOrder([
            'Day Care', 'Baby Class', 'Middle Class', 'Top Class',
            'Primary 1', 'Primary 2', 'Primary 3', 'Primary 4', 'Primary 5', 'Primary 6', 'Primary 7',
        ]);
        $this->assertSame(11, $class->intake->classes()->count());
        $this->assertTrue($class->fresh()->available);
    }

    public function test_admissions_revalidate_class_and_kampala_deadline_at_submission(): void
    {
        $this->travelTo('2027-01-18 14:59:00');
        $class = $this->intakeClass();
        $class->intake->update(['closes_at' => '2027-01-18 15:00:00']); // 18:00 in Kampala
        $path = '/admissions/apply';
        $data = [
            ...self::DETAILS, ...self::LEARNER, 'selection' => $class->id,
            'guardian_declaration' => '1', 'submission_token' => $this->formToken($path), 'intent' => 'submit',
        ];

        $this->post($path, [...$data, 'phone' => 'invalid'])->assertSessionHasErrors('phone');
        $class->update(['available' => false]);
        $this->post($path, $data)->assertSessionHasErrors('selection');
        $class->update(['available' => true]);
        $this->travelTo('2027-01-18 15:00:00');
        $this->post($path, $data)->assertSessionHasErrors('selection');
        $this->get($path)->assertOk()->assertDontSee('name="submission_token"', false);
        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_vacancies_require_a_pdf_and_only_recruitment_can_download_it(): void
    {
        $this->fakeTurnstile('recruitment');
        Storage::fake('local');
        $vacancy = $this->vacancy();
        $path = '/careers/'.$vacancy->slug.'/apply';
        $data = [...self::DETAILS, ...self::BIOGRAPHY, 'submission_token' => $this->formToken($path)];

        $fakePdf = tmpfile();
        fwrite($fakePdf, 'This is plain text.');
        $this->post($path, [...$data, 'cv' => new UploadedFile(stream_get_meta_data($fakePdf)['uri'], 'cv.pdf', null, null, true)])
            ->assertSessionHasErrors('cv');
        fclose($fakePdf);
        $this->post($path, [...$data, 'email' => '', 'cv' => $this->pdf()])->assertSessionHasErrors('email');
        $this->get($path)->assertSee('data-action="recruitment"', false);
        $this->post($path, [...$data, 'cv' => $this->pdf()])->assertSessionHasErrors('cf-turnstile-response');
        $this->post($path, [...$data, 'cf-turnstile-response' => 'test-token', 'cv' => $this->pdf()])->assertStatus(303);
        $submission = Submission::sole();
        Storage::disk('local')->assertExists($submission->cv_path);
        $this->assertSame('Synthetic qualification', $submission->profile['qualifications']);
        $this->post($path, $data)->assertStatus(303); // The original upload is reused.
        $this->assertCount(1, Storage::disk('local')->allFiles('teacher-cvs'));
        $this->assertDatabaseCount('jobs', 1);
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $submission->id, 'purpose' => 'applicant', 'status' => 'queued']);
        Http::assertSentCount(1);

        $download = route('staff.cv', $submission);
        $this->get($download)->assertForbidden();
        $this->get('/storage/'.$submission->cv_path)->assertNotFound();
        $this->actingAs($this->staff(StaffRole::Admissions))->get($download)->assertForbidden();
        $this->actingAs($this->staff(StaffRole::Editor))->get($download)->assertForbidden();
        $this->actingAs($this->staff(StaffRole::Recruiter))->get($download)->assertOk()->assertDownload($submission->reference.'-cv.pdf');
    }

    public function test_closed_and_draft_vacancies_are_hidden_and_rechecked(): void
    {
        Storage::fake('local');
        $vacancy = $this->vacancy();
        $path = '/careers/'.$vacancy->slug;
        $data = [...self::DETAILS, ...self::BIOGRAPHY, 'submission_token' => $this->formToken($path.'/apply')];

        $vacancy->update(['closes_at' => now()]);
        $this->get($path)->assertNotFound();
        $this->post($path.'/apply', [...$data, 'cv' => $this->pdf()])->assertSessionHasErrors('vacancy');

        $vacancy->update(['closes_at' => now()->addDay(), 'state' => 'draft']);
        $this->get('/careers')->assertDontSee($vacancy->title);
        $this->get($path.'/apply')->assertNotFound();
        $this->post($path.'/apply', [...$data, 'cv' => $this->pdf()])->assertSessionHasErrors('vacancy');
        $this->assertDatabaseCount('submissions', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_enquiry_collection_requires_live_approval_and_token_matches_notice(): void
    {
        $path = '/contact';
        $localToken = $this->formToken($path.'?visit=1');
        $data = [
            ...self::DETAILS, 'enquiry_type' => 'visit',
            'message' => 'Synthetic visit request', 'submission_token' => $localToken,
        ];

        $this->app->detectEnvironment(fn () => 'production');
        $this->get($path)->assertDontSee('Send an enquiry');
        $this->post($path, $data)->assertStatus(419);
        unset($data['privacy']);
        $data['_token'] = session()->token();
        $this->post($path, $data)->assertForbidden();

        SiteSetting::findOrFail(1)->update(['forms_enabled' => true, 'privacy_notice' => 'Synthetic approved notice for testing.']);
        $this->post($path, $data)->assertForbidden();
        config(['workflows.turnstile.site_key' => 'test-site', 'workflows.turnstile.secret_key' => 'test-secret',
            'workflows.turnstile.hostname' => 'bagimu.example.test']);
        $this->post($path, $data)->assertSessionHasErrors('submission_token');
        $data['submission_token'] = $this->formToken($path);
        $this->get($path)->assertSee('data-action="enquiry"', false)
            ->assertSee('Synthetic approved notice for testing.')->assertDontSee('name="privacy"', false);
        $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
        Http::preventStrayRequests();
        Http::fake([$url => Http::sequence()
            ->push(['success' => true, 'action' => 'recruitment', 'hostname' => 'bagimu.example.test'])
            ->push(['success' => true, 'action' => 'enquiry', 'hostname' => 'wrong.example.test'])
            ->push(['success' => true, 'action' => 'enquiry', 'hostname' => 'bagimu.example.test'])]);
        $this->post($path, $data)->assertSessionHasErrors('cf-turnstile-response');
        $data['cf-turnstile-response'] = 'synthetic-turnstile-response';
        $this->post($path, $data)->assertSessionHasErrors('cf-turnstile-response');
        $this->post($path, $data)->assertSessionHasErrors('cf-turnstile-response');
        $this->assertDatabaseCount('submissions', 0);
        $this->post($path, $data)->assertStatus(303);
        $this->post($path, $data)->assertStatus(303);
        $this->assertDatabaseHas('submissions', [
            'kind' => SubmissionKind::Enquiry->value, 'enquiry_type' => 'visit',
            'privacy_notice' => 'Synthetic approved notice for testing.',
        ]);
        $this->assertDatabaseCount('submissions', 1);
        Http::assertSentCount(3);
    }

    public function test_public_submission_rate_limit_applies_to_invalid_requests(): void
    {
        for ($request = 0; $request < 12; $request++) {
            $this->post('/contact', [])->assertRedirect();
        }

        $this->post('/contact', [])->assertTooManyRequests();
    }

    private function fakeTurnstile(string $action): void
    {
        config([
            'workflows.turnstile.enabled' => true,
            'workflows.turnstile.site_key' => 'test-site',
            'workflows.turnstile.secret_key' => 'test-secret',
        ]);
        Http::preventStrayRequests();
        Http::fake(['https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true, 'action' => $action])]);
    }

    private function formToken(string $path): string
    {
        $response = $this->get($path)->assertOk();
        $this->assertSame(1, preg_match('/name="submission_token" value="([^"]+)"/', $response->getContent(), $matches));
        $this->withCookie(config('session.cookie'), session()->getId());

        return $matches[1];
    }

    private function intakeClass(): IntakeClass
    {
        return Intake::create([
            'academic_year' => '2027', 'term' => 'Term 1', 'state' => 'published',
            'opens_at' => now()->subDay(), 'closes_at' => now()->addDay(),
        ])->classes()->create(['name' => 'Primary 1']);
    }

    private function vacancy(): Vacancy
    {
        return Vacancy::create([
            'title' => 'Synthetic Primary Teacher', 'slug' => 'synthetic-primary-teacher', 'description' => 'Test role',
            'location' => 'Wakiso', 'employment_type' => 'Full time', 'duties' => 'Teach a class', 'requirements' => 'Teaching qualification',
            'state' => 'published', 'opens_at' => now()->subDay(), 'closes_at' => now()->addDay(),
        ]);
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('test-cv.pdf', "%PDF-1.4\n% Synthetic CV\n%%EOF\n");
    }

    private function staff(StaffRole $role): User
    {
        return User::factory()->create(['staff_role' => $role]);
    }
}
