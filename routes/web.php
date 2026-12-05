<?php

use App\Http\Controllers\SeoController;
use App\Http\Controllers\StaffNotificationController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware('web')->group(function (): void {
    foreach (config('site.pages') as $name => $page) {
        if (! in_array($name, ['admissions-apply', 'contact'], true)) {
            Route::get($page['path'], [WebsiteController::class, 'page'])->name($name);
        }
    }

    Route::permanentRedirect('/gallery', '/school-life#gallery');
    Route::get('/gallery/{slug}', [WebsiteController::class, 'album'])->where('slug', '[a-z0-9-]+')->name('gallery.show');
    Route::get('/gallery/{slug}/photos/{index}', [WebsiteController::class, 'albumImage'])
        ->where(['slug' => '[a-z0-9-]+', 'index' => '[0-9]{1,3}'])->name('gallery.image');
    Route::get('/news/{slug}/image', [WebsiteController::class, 'articleImage'])->where('slug', '[a-z0-9-]+')->name('news.image');
    Route::get('/news/{slug}', [WebsiteController::class, 'article'])->where('slug', '[a-z0-9-]+')->name('news.show');
    Route::get('/careers/{slug}', [WebsiteController::class, 'vacancy'])->where('slug', '[a-z0-9-]+')->name('careers.show');

    Route::get('/school-photos/{photo}-{width}.webp', [WebsiteController::class, 'photo'])
        ->where(['photo' => '[a-z-]+', 'width' => '480|800|960|1280|1920'])->name('school.photo');
    Route::get('/robots.txt', [SeoController::class, 'robots']);
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

    foreach ([
        '/home' => '/',
        '/about-us' => '/about',
        '/contact-us' => '/contact',
        '/prefects' => '/school-life#pupil-leadership',
        '/enrollment-form' => '/admissions',
        '/wp-content/uploads/2024/03/Admission-Form-2024.pdf' => '/admissions',
        '/staff-enrolment-form' => '/careers',
        '/'.config('school-content.legacy_news_slug') => '/news/'.config('school-content.legacy_news_slug'),
    ] as $oldPath => $destination) {
        Route::permanentRedirect($oldPath, $destination);
    }
});

Route::get('/contact', [WebsiteController::class, 'page'])->name('contact');
Route::get('/admissions/apply', [SubmissionController::class, 'admission'])->name('admissions-apply');
Route::get('/careers/{slug}/apply', [SubmissionController::class, 'recruitment'])->where('slug', '[a-z0-9-]+')->name('careers.apply');
Route::get('/submission/received', [SubmissionController::class, 'receipt'])->name('submission.received');

Route::middleware('throttle:12,1')->group(function (): void {
    Route::post('/contact', [SubmissionController::class, 'submitEnquiry'])->name('contact.submit');
    Route::post('/admissions/apply', [SubmissionController::class, 'submitAdmission'])->name('admissions.submit');
    Route::post('/careers/{slug}/apply', [SubmissionController::class, 'submitRecruitment'])->where('slug', '[a-z0-9-]+')->name('careers.submit');
});

Route::post('/admin/submission-notifications', StaffNotificationController::class)
    ->middleware(['auth', 'throttle:60,1'])->name('staff.notifications');

Route::get('/admin/submissions/{submission}/cv', [SubmissionController::class, 'cv'])
    ->whereNumber('submission')->name('staff.cv');

Route::get('/admin/gallery-photos/{album}/{index}', [WebsiteController::class, 'staffGalleryImage'])
    ->whereNumber(['album', 'index'])->name('staff.gallery.image');
