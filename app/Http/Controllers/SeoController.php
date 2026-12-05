<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Vacancy;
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
            foreach (config('site.pages') as $name => $page) {
                if (Site::isIndexable(Site::page($name))) {
                    $entries[] = Site::url($page['path']);
                }
            }

            $collections = [
                'news' => Article::published()->pluck('slug'),
                'careers' => Vacancy::open()->pluck('slug'),
            ];

            foreach ($collections as $path => $slugs) {
                foreach ($slugs as $slug) {
                    $entries[] = Site::url("/$path/$slug");
                }
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($entries as $entry) {
            $url = htmlspecialchars($entry, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $xml .= "  <url><loc>{$url}</loc></url>\n";
        }

        return response($xml."</urlset>\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
