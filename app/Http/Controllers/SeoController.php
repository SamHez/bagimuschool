<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $body = Site::indexingEnabled()
            ? "User-agent: *\nDisallow: /admin\nDisallow: /filament/\nDisallow: /livewire\nSitemap: ".Site::url('/sitemap.xml')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $entries = [];

        if (Site::indexingEnabled()) {
            $pages = Site::pages();

            foreach ($pages as $page) {
                if (Site::isIndexable($page)) {
                    $entries[] = Site::url($page['path']);
                }
            }

            $collections = [
                'gallery' => $pages['gallery']['ready'] ? Site::albums() : [],
                'news' => config('site.articles'),
                'careers' => config('site.vacancies'),
            ];

            foreach ($collections as $path => $items) {
                foreach (array_keys($items) as $slug) {
                    $entries[] = Site::url("/$path/$slug");
                }
            }
        }

        return response()->view('seo.sitemap', compact('entries'), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
