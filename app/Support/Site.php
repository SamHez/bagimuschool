<?php

namespace App\Support;

use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\Intake;
use App\Models\SiteSetting;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Collection;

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

    public static function settings(): ?SiteSetting
    {
        $attributes = request()->attributes;
        if (! $attributes->has('bagimu.settings')) {
            $attributes->set('bagimu.settings', SiteSetting::find(1));
        }

        return $attributes->get('bagimu.settings');
    }

    public static function phone(): string
    {
        return static::settings()?->phone ?: config('site.phone');
    }

    public static function email(): string
    {
        return static::settings()?->email ?: config('site.email');
    }

    public static function address(): string
    {
        return static::settings()?->address ?: config('site.address');
    }

    public static function location(): string
    {
        return static::settings()?->location ?: config('site.location');
    }

    public static function mapQuery(): string
    {
        return static::settings()?->map_query ?: config('site.name').', '.static::location().', Uganda';
    }

    public static function mapUrl(): string
    {
        return 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => static::mapQuery()]);
    }

    public static function registrationOpen(): bool
    {
        return static::settings()?->registration_open ?? true;
    }

    public static function telephone(): string
    {
        return preg_replace('/[^+0-9]/', '', static::phone());
    }

    public static function approvedPrivacyNotice(): ?string
    {
        $settings = static::settings();

        return $settings?->forms_enabled && filled($settings->privacy_notice) ? $settings->privacy_notice : null;
    }

    public static function openIntakes(): Collection
    {
        return Intake::open()
            ->withWhereHas('classes', fn ($query) => $query->where('available', true)->orderBy('name'))
            ->orderBy('closes_at')->get();
    }

    public static function albums(): array
    {
        $albums = GalleryAlbum::published()->latest('id')->get()->mapWithKeys(fn (GalleryAlbum $album) => [
            $album->slug => [
                ...$album->only('title', 'description'),
                'media' => array_values($album->images),
                'ready' => true,
            ],
        ])->all();

        if (static::canShowPupilPhotos()) {
            $fallbacks = collect(config('site.albums'))->except(array_keys($albums));
            $managedSlugs = GalleryAlbum::query()->whereIn('slug', array_keys(config('site.albums')))
                ->where('preview_only', false)->pluck('slug');

            if ($managedSlugs->contains('school-life-in-pictures')) {
                $managedSlugs->push('a-day-at-bagimu');
            }

            $albums += $fallbacks->except($managedSlugs->all())->map(fn (array $album) => [
                ...$album, 'ready' => config('site.pupil_photos_approved'),
            ])->all();
        }

        return $albums;
    }

    public static function page(string $name): array
    {
        $page = config('site.pages')[$name];
        $page['ready'] = match ($name) {
            'news' => Article::published()->exists(),
            'careers' => Vacancy::open()->exists(),
            'privacy' => static::approvedPrivacyNotice() !== null,
            default => $page['ready'],
        };

        return $page;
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
                'telephone' => static::telephone(),
                'email' => static::email(),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => static::address(),
                    'addressLocality' => static::location(),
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

        if (isset($page['structured_data']) && static::isIndexable($page)) {
            $schema[] = $page['structured_data'];
        }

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
