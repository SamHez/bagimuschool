<?php

use App\Http\Controllers\SeoController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware('web')->group(function (): void {
    foreach (config('site.pages') as $name => $page) {
        Route::get($page['path'], [WebsiteController::class, 'page'])->name($name);
    }

    Route::get('/gallery/{slug}', [WebsiteController::class, 'album'])->where('slug', '[a-z0-9-]+')->name('gallery.show');
    Route::get('/news/{slug}', [WebsiteController::class, 'article'])->where('slug', '[a-z0-9-]+')->name('news.show');
    Route::get('/careers/{slug}', [WebsiteController::class, 'vacancy'])->where('slug', '[a-z0-9-]+')->name('careers.show');
    Route::get('/careers/{slug}/apply', [WebsiteController::class, 'vacancyApply'])->where('slug', '[a-z0-9-]+')->name('careers.apply');

    Route::get('/school-photos/{photo}-{width}.webp', [WebsiteController::class, 'photo'])
        ->where(['photo' => '[a-z-]+', 'width' => '480|960'])->name('school.photo');
    Route::get('/robots.txt', [SeoController::class, 'robots']);
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
});
