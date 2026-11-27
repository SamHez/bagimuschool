<?php

namespace App\Support;

class Site
{
    public static function indexingEnabled(): bool
    {
        return app()->isProduction() && config('site.indexable');
    }

    public static function isIndexable(array $page): bool
    {
        return static::indexingEnabled() && ($page['ready'] ?? false);
    }

    public static function url(string $path): string
    {
        return rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
    }

    public static function canShowPupilPhotos(): bool
    {
        return app()->isLocal() || config('site.pupil_photos_approved');
    }

    public static function albums(): array
    {
        return static::canShowPupilPhotos() ? config('site.albums') : [];
    }

    public static function pages(): array
    {
        $pages = config('site.pages');
        $pages['gallery']['ready'] = config('site.pupil_photos_approved') && static::albums() !== [];
        $pages['news']['ready'] = config('site.articles') !== [];
        $pages['careers']['ready'] = config('site.vacancies') !== [];

        return $pages;
    }

    public static function breadcrumbs(array $page): array
    {
        $pages = config('site.pages');
        if ($page['path'] === '/') {
            return [];
        }

        $trail = [['title' => 'Home', 'path' => '/']];
        $ancestors = [];
        $parent = $page['parent'] ?? null;

        while ($parent !== null) {
            $ancestor = $pages[$parent];
            $ancestors[] = $ancestor;
            $parent = $ancestor['parent'] ?? null;
        }

        return [...$trail, ...array_reverse($ancestors), $page];
    }

    public static function structuredData(array $page, array $breadcrumbs): string
    {
        $home = static::url('/');
        $canonical = static::url($page['path']);
        $schoolId = $home.'#school';
        $schema = [
            [
                '@type' => 'School',
                '@id' => $schoolId,
                'name' => config('site.name'),
                'url' => $home,
                'logo' => static::url('/images/bagimu-crest.png'),
                'telephone' => config('site.telephone_uri'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => config('site.address'),
                    'addressLocality' => 'Bbira–Nakabugo',
                    'addressRegion' => 'Wakiso',
                    'addressCountry' => 'UG',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $home.'#website',
                'name' => config('site.name'),
                'url' => $home,
                'publisher' => ['@id' => $schoolId],
                'inLanguage' => 'en-UG',
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonical.'#page',
                'url' => $canonical,
                'name' => $page['title'],
                'description' => $page['description'],
                'isPartOf' => ['@id' => $home.'#website'],
            ],
        ];

        if ($breadcrumbs !== []) {
            $schema[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_map(
                    fn (array $crumb, int $index) => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $crumb['title'],
                        'item' => static::url($crumb['path']),
                    ],
                    $breadcrumbs,
                    array_keys($breadcrumbs),
                ),
            ];
        }

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $schema],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        );
    }
}
