<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\Intake;
use App\Models\Vacancy;
use Database\Seeders\SchoolLaunchSeeder;
use Database\Seeders\SchoolVacancySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_navigation_links_to_separate_public_pages(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('Bright beginnings.')
            ->assertSee('aria-current="page"', false)
            ->assertSee('>Home</a>', false)
            ->assertSee('href="/school-life"', false)
            ->assertDontSee('/livewire')
            ->assertDontSee('/filament');

        foreach (['/about', '/learning', '/learning/early-years', '/learning/primary', '/school-life', '/admissions', '/news', '/careers', '/privacy'] as $path) {
            $this->get($path)->assertOk()->assertHeaderMissing('Set-Cookie');
        }

        $this->get('/about')->assertDontSee('aria-label="Breadcrumb"', false);
        $this->get('/gallery')->assertMovedPermanently()->assertRedirect('/school-life#gallery');
        $this->get('/admissions/apply')->assertSee('Online applications are currently unavailable');
        $this->get('/careers')->assertSee('No vacancies listed')->assertDontSee('Current vacancies')->assertDontSee('View vacancies');
        $this->travelTo('2026-12-02 09:00:00');
        $this->get('/news')->assertSeeInOrder([
            'Learning through play at Bagimu',
            'Planning your first visit to Bagimu',
            'Bagimu featured in a Wakiso school survey',
        ]);
        $this->get('/news/planning-your-first-visit-to-bagimu')->assertOk()->assertSee('Planning your first visit to Bagimu');
        $this->get('/news/preview-playing-and-learning')->assertOk()->assertSee('Learning through play at Bagimu');
        $this->get('/news/unpublished')->assertNotFound();
        $this->get('/careers/unpublished/apply')->assertNotFound();
        $this->post('/admissions/apply')->assertSessionHasErrors(['selection', 'name']);
    }

    public function test_stage_and_production_indexing_use_explicit_gates_and_the_configured_canonical(): void
    {
        $this->withoutVite();
        config(['app.url' => 'https://bagimupreandprimaryschool.co.ug', 'site.indexable' => true]);

        $this->get('/robots.txt')->assertSee('Disallow: /');
        $this->get('/sitemap.xml')->assertDontSee('<loc>', false);
        $this->get('/about')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->app->detectEnvironment(fn () => 'production');

        $this->get('http://staging.example.test/about?utm_source=test')
            ->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<link rel="canonical" href="https://bagimupreandprimaryschool.co.ug/about">', false)
            ->assertSee('"@type":"School"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:description"', false)
            ->assertSee(config('site.pages.about.seo_description'));

        $sitemap = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://bagimupreandprimaryschool.co.ug/about</loc>', false)
            ->assertDontSee('/admissions/apply')
            ->assertDontSee('/gallery')
            ->assertSee('<loc>https://bagimupreandprimaryschool.co.ug/careers</loc>', false)
            ->assertDontSee('/careers/unpublished')
            ->assertSee('/news/'.config('school-content.legacy_news_slug'));

        $xml = new \DOMDocument;
        $this->assertTrue($xml->loadXML($sitemap->getContent()));
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $xml->documentElement->namespaceURI);
        $this->get('/robots.txt')->assertSee('Sitemap: https://bagimupreandprimaryschool.co.ug/sitemap.xml');

        $article = '/news/'.config('school-content.legacy_news_slug');
        $this->get($article)->assertOk()
            ->assertSee('"@type":"Article"', false)
            ->assertSee('property="article:published_time"', false)
            ->assertSee('property="og:image" content="https://bagimupreandprimaryschool.co.ug/images/campus-960.webp"', false);
        $this->get('/admissions/apply')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/privacy')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/missing')->assertNotFound()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_pupil_photos_and_albums_are_gated_outside_local_development(): void
    {
        $this->withoutVite();
        config(['site.pupil_photos_approved' => false]);

        $this->get('/')->assertSee('campus-960.webp')->assertDontSee('pupils-960.webp');
        $this->get('/gallery/a-day-at-bagimu')->assertNotFound();
        $this->get('/school-photos/pupils-480.webp')->assertNotFound();
        $this->get('/school-photos/school-friends-1920.webp')->assertNotFound();

        $this->app->detectEnvironment(fn () => 'local');

        $this->get('/gallery/a-day-at-bagimu')->assertMovedPermanently()->assertRedirect('/school-life#album-a-day-at-bagimu');
        $this->get('/school-life')->assertOk()->assertSee('id="album-a-day-at-bagimu"', false)
            ->assertDontSee('Explore Bagimu school life')->assertSee('pupils-480.webp');
        $this->get('/')->assertSee('/school-photos/school-friends-480.webp')->assertSee('/school-photos/outdoor-games-1920.webp');
        $this->get('/school-photos/school-friends-1920.webp')->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get('/school-photos/pupils-480.webp')->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get('/school-photos/unknown-480.webp')->assertNotFound();
        $this->get('/school-photos/pupils-300.webp')->assertNotFound();

        GalleryAlbum::create([
            'slug' => 'a-day-at-bagimu', 'title' => 'Managed school album', 'description' => 'Test album',
            'images' => [], 'state' => 'draft', 'photos_approved' => false,
        ]);
        $this->get('/school-life')->assertDontSee('id="album-a-day-at-bagimu"', false);
        $this->get('/gallery/a-day-at-bagimu')->assertNotFound();
    }

    public function test_launch_seed_retires_the_old_intake_and_makes_the_existing_gallery_manageable(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->travelTo(now()->setDate(2026, 12, 2));
        $legacy = Intake::create([
            'term' => 'Intake', 'academic_year' => 2026, 'state' => 'published',
            'opens_at' => now()->subDay(), 'closes_at' => now()->addMonth(),
        ]);
        $legacy->classes()->create(['name' => 'Previous class', 'available' => true]);

        $this->seed(SchoolLaunchSeeder::class);
        $this->assertSame('closed', $legacy->fresh()->state);
        $this->get('/admissions')->assertSee('January Intake · 2027')->assertDontSee('Intake · 2026');

        $album = GalleryAlbum::whereSlug('school-life-in-pictures')->sole();
        $this->assertCount(13, $album->images);
        $this->get('/gallery/school-life-in-pictures/photos/0')->assertNotFound();
        config(['site.pupil_photos_approved' => true]);
        $this->get('/gallery/school-life-in-pictures/photos/0')->assertOk();

        $album->update(['title' => 'Edited by staff', 'state' => 'draft']);
        $this->seed(SchoolLaunchSeeder::class);
        $this->assertSame('Edited by staff', $album->fresh()->title);
        $this->get('/school-life')->assertDontSee('id="album-a-day-at-bagimu"', false)
            ->assertDontSee('id="album-school-life-in-pictures"', false);
    }

    public function test_release_installs_vacancies_as_drafts_and_preserves_existing_listings(): void
    {
        $this->withoutVite();
        config(['site.indexable' => true, 'app.url' => 'https://bagimupreandprimaryschool.co.ug']);
        $this->app->detectEnvironment(fn () => 'production');

        $slugs = ['early-years-educator', 'primary-class-teacher', 'classroom-assistant'];
        $this->assertDatabaseCount('vacancies', 3);
        foreach ($slugs as $slug) {
            $this->assertDatabaseHas('vacancies', ['slug' => $slug, 'state' => 'draft']);
            $this->get('/careers/'.$slug)->assertNotFound();
            $this->get('/sitemap.xml')->assertDontSee('/careers/'.$slug);
        }

        $listing = Vacancy::whereSlug($slugs[0])->firstOrFail();
        $listing->update(['title' => 'Edited by school staff', 'state' => 'published']);
        $this->seed(SchoolVacancySeeder::class);

        $this->assertDatabaseCount('vacancies', 3);
        $this->assertDatabaseHas('vacancies', [
            'id' => $listing->id, 'title' => 'Edited by school staff', 'state' => 'published',
        ]);
    }
}
