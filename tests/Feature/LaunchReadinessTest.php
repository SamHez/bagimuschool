<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\SiteSetting;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaunchReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_retained_wordpress_urls_redirect_once_to_current_content(): void
    {
        $this->withoutVite();
        $slug = config('school-content.legacy_news_slug');

        foreach ([
            '/home' => '/',
            '/about-us' => '/about',
            '/contact-us' => '/contact',
            '/prefects' => '/school-life#pupil-leadership',
            '/enrollment-form' => '/admissions',
            '/wp-content/uploads/2024/03/Admission-Form-2024.pdf' => '/admissions',
            '/staff-enrolment-form' => '/careers',
            "/$slug" => "/news/$slug",
        ] as $old => $new) {
            $this->get($old.'/')->assertMovedPermanently()->assertRedirect($new);
            $this->get($new)->assertOk();
        }

        $this->assertSame('2021-03-17', Article::whereSlug($slug)->firstOrFail()->published_at->toDateString());
        $this->get('/sample-page')->assertNotFound();
    }

    public function test_only_open_detail_pages_get_public_job_markup(): void
    {
        $this->withoutVite();
        $vacancy = Vacancy::create([
            'title' => 'Class Teacher',
            'slug' => 'class-teacher',
            'description' => 'Teach at Bagimu.',
            'duties' => 'Plan lessons, support pupils.',
            'requirements' => 'Teaching qualification.',
            'location' => 'Wakiso',
            'employment_type' => 'Full-time',
            'opens_at' => now()->subDay(),
            'closes_at' => now()->addDay(),
            'state' => 'published',
        ]);
        $path = '/careers/'.$vacancy->slug;
        config(['site.indexable' => true, 'app.url' => 'https://bagimupreandprimaryschool.co.ug']);
        $this->get($path)->assertOk()->assertDontSee('"@type":"JobPosting"', false);
        $this->app->detectEnvironment(fn () => 'production');
        $this->get($path)->assertOk()->assertDontSee('"@type":"JobPosting"', false);
        SiteSetting::findOrFail(1)->update(['forms_enabled' => true, 'privacy_notice' => 'Synthetic privacy notice for recruitment tests.']);
        $this->get($path)->assertOk()->assertDontSee('"@type":"JobPosting"', false);
        config(['workflows.turnstile.site_key' => 'test-site', 'workflows.turnstile.secret_key' => 'test-secret']);
        $this->get($path)->assertOk()->assertSee('"@type":"JobPosting"', false)->assertSee('validThrough');
        $this->get('/careers')->assertDontSee('"@type":"JobPosting"', false);
        $this->get('/sitemap.xml')->assertSee($path);

        $vacancy->update(['closes_at' => now()]);
        $this->get($path)->assertNotFound()->assertDontSee('"@type":"JobPosting"', false);
        $this->get('/sitemap.xml')->assertDontSee($path);
    }
}
