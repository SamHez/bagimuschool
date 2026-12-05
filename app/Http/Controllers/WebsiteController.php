<?php

namespace App\Http\Controllers;

use App\Enums\StaffRole;
use App\Enums\SubmissionKind;
use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\User;
use App\Models\Vacancy;
use App\Support\PublicForms;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WebsiteController extends Controller
{
    public function page(Request $request): Response
    {
        $name = $request->route()->getName();
        $page = Site::page($name);
        $view = match ($name) {
            'early-years', 'primary' => 'programme',
            'privacy' => 'information',
            default => $name,
        };
        $data = match ($name) {
            'home', 'news', 'school-life' => ['articles' => Article::published()->latest('published_at')
                ->when($name !== 'news', fn ($query) => $query->limit(3))
                ->get(['title', 'slug', 'description', 'published_at', 'event_at', 'image', 'image_alt', 'image_approved'])],
            'admissions' => ['intakes' => Site::openIntakes(), 'canApply' => PublicForms::notice(Site::settings()) !== null],
            'careers' => ['vacancies' => Vacancy::open()->orderBy('closes_at')->get()],
            'contact' => $this->contactForm($request),
            default => [],
        };

        return $this->render($view, $page, ['name' => $name, ...$data]);
    }

    public function album(string $slug): RedirectResponse
    {
        $albums = Site::albums();
        if ($slug === 'a-day-at-bagimu' && ! isset($albums[$slug]) && isset($albums['school-life-in-pictures']['media'])) {
            $slug = 'school-life-in-pictures';
        }

        abort_unless(isset($albums[$slug]), 404);

        return redirect(route('school-life', absolute: false).'#album-'.$slug, 301);
    }

    public function albumImage(string $slug, int $index): BinaryFileResponse
    {
        $album = GalleryAlbum::published()->whereSlug($slug)->firstOrFail();
        $file = array_values($album->images)[$index]['file'] ?? null;

        return $this->editorialImage($file, 'gallery');
    }

    public function articleImage(string $slug): BinaryFileResponse
    {
        $article = Article::published()->whereSlug($slug)->firstOrFail();
        abort_unless($article->hasPublicImage(), 404);

        return $this->editorialImage($article->image, 'news');
    }

    public function staffGalleryImage(Request $request, GalleryAlbum $album, int $index): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasStaffAccess(StaffRole::Editor), 403);
        abort_if($album->preview_only, 404);

        return $this->editorialImage(array_values($album->images)[$index]['file'] ?? null, 'gallery', private: true);
    }

    private function editorialImage(?string $file, string $directory, bool $private = false): BinaryFileResponse
    {
        abort_unless($file && preg_match('~^'.$directory.'/[a-z0-9_-]+\.(jpe?g|png|webp)$~iD', $file, $matches), 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($file), 404);

        $mime = match (strtolower($matches[1])) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        };

        return new BinaryFileResponse($disk->path($file), headers: [
            'Cache-Control' => $private ? 'private, no-store' : 'public, no-cache',
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ], public: ! $private);
    }

    public function article(string $slug): Response
    {
        $article = Article::published()->whereSlug($slug)->firstOrFail();

        $path = route('news.show', ['slug' => $slug], absolute: false);
        $image = $this->articleShareImage($article);

        return $this->render('article', [
            ...$article->only('title', 'description'),
            'path' => $path,
            'share_image' => $image,
            'published_at' => $article->published_at->toAtomString(),
            'structured_data' => [
                '@type' => 'Article',
                '@id' => Site::url($path).'#article',
                'headline' => $article->title,
                'description' => $article->description,
                'datePublished' => $article->published_at->toAtomString(),
                'image' => $image['url'],
                'inLanguage' => 'en-UG',
                'mainEntityOfPage' => ['@id' => Site::url($path).'#page'],
                'publisher' => ['@id' => Site::url('/').'#school'],
            ],
            'parent' => 'news',
            'og_type' => 'article',
            'ready' => true,
        ], compact('article'));
    }

    private function articleShareImage(Article $article): array
    {
        if ($article->hasPublicImage() && Storage::disk('local')->exists($article->image)) {
            return [
                'url' => Site::url(route('news.image', ['slug' => $article->slug], absolute: false)),
                'alt' => $article->image_alt,
            ];
        }

        $photo = Site::canShowPupilPhotos() ? config('school-content.news_covers.'.$article->slug, 'campus') : 'campus';
        $path = $photo === 'campus' ? '/images/campus-960.webp' : '/school-photos/'.$photo.'-960.webp';

        return [
            'url' => Site::url($path),
            'alt' => config('site.photos.'.$photo.'.alt'),
            'width' => 960,
            'height' => config('site.photos.'.$photo.'.height'),
        ];
    }

    public function vacancy(string $slug): Response
    {
        $vacancy = Vacancy::open()->whereSlug($slug)->firstOrFail();
        $canApply = PublicForms::notice(Site::settings()) !== null;

        return $this->render('vacancy', [
            ...$vacancy->only('title', 'description'),
            'path' => '/careers/'.$slug,
            'parent' => 'careers',
            'ready' => true,
            'structured_data' => $canApply ? [
                '@type' => 'JobPosting',
                'title' => $vacancy->title,
                'description' => '<p>'.e($vacancy->description).'</p><p>'.nl2br(e($vacancy->duties))
                    .'</p><p>'.nl2br(e($vacancy->requirements)).'</p>',
                'datePosted' => $vacancy->opens_at->toAtomString(),
                'validThrough' => $vacancy->closes_at->toAtomString(),
                'hiringOrganization' => [
                    '@type' => 'Organization',
                    '@id' => Site::url('/').'#school',
                    'name' => config('site.name'),
                    'sameAs' => Site::url('/'),
                    'logo' => Site::url('/images/bagimu-crest.png'),
                ],
                'jobLocation' => [
                    '@type' => 'Place',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => $vacancy->location,
                        'addressCountry' => 'UG',
                    ],
                ],
            ] : null,
        ], compact('vacancy', 'canApply'));
    }

    private function contactForm(Request $request): array
    {
        $notice = PublicForms::notice(Site::settings());

        return [
            'notice' => $notice,
            'approvedNotice' => Site::approvedPrivacyNotice(),
            'token' => $notice === null ? null : PublicForms::issue($request, SubmissionKind::Enquiry, $notice),
        ];
    }

    public function photo(string $photo, string $width): BinaryFileResponse
    {
        $photos = config('site.photos');
        abort_unless(Site::canShowPupilPhotos() && isset($photos[$photo]) && $photo !== 'campus', 404);

        abort_unless(in_array((int) $width, [480, 960, ...($photos[$photo]['additional_widths'] ?? [])], true), 404);

        return response()->file(resource_path("school-photos/$photo-$width.webp"), [
            'Content-Type' => 'image/webp',
            'Cache-Control' => app()->isLocal() ? 'private, no-store' : 'public, max-age=3600',
        ]);
    }

    private function render(string $view, array $page, array $data = []): Response
    {
        $headers = Site::isIndexable($page) ? [] : ['X-Robots-Tag' => 'noindex, nofollow'];

        return response()->view('pages.'.$view, ['page' => $page, ...$data], 200, $headers);
    }
}
