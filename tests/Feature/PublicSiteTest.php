<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_navigation_links_to_separate_public_pages(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('A joyful place')
            ->assertSee('aria-current="page"', false)
            ->assertSee('>Home</a>', false)
            ->assertSee('href="/school-life"', false)
            ->assertDontSee('/livewire')
            ->assertDontSee('/filament');

        foreach (['/about', '/learning', '/learning/early-years', '/learning/primary', '/school-life', '/admissions', '/news', '/careers', '/privacy'] as $path) {
            $this->get($path)->assertOk()->assertHeaderMissing('Set-Cookie');
        }

        $this->get('/gallery')->assertMovedPermanently()->assertRedirect('/school-life#gallery');
        $this->get('/admissions/apply')->assertSee('Online applications are currently unavailable');
        $this->get('/careers')->assertSee('No vacancies listed');
        $this->get('/news')->assertSee('Bagimu featured in a Wakiso school survey');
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
            ->assertSee('property="og:image"', false);

        $this->get('/sitemap.xml')
            ->assertSee('<loc>https://bagimupreandprimaryschool.co.ug/about</loc>', false)
            ->assertDontSee('/admissions/apply')
            ->assertDontSee('/gallery')
            ->assertDontSee('/careers')
            ->assertSee('/news/'.config('school-content.legacy_news_slug'));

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

        $this->app->detectEnvironment(fn () => 'local');

        $this->get('/gallery/a-day-at-bagimu')->assertMovedPermanently()->assertRedirect('/school-life#album-a-day-at-bagimu');
        $this->get('/school-life')->assertOk()->assertSee('Explore Bagimu school life')->assertSee('pupils-480.webp');
        $this->get('/school-photos/pupils-480.webp')->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get('/school-photos/unknown-480.webp')->assertNotFound();
        $this->get('/school-photos/pupils-300.webp')->assertNotFound();
    }
}
