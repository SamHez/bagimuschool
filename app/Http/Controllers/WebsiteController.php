<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionKind;
use App\Models\Article;
use App\Models\GalleryAlbum;
use App\Models\Vacancy;
use App\Support\PublicForms;
use App\Support\Site;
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
            'home', 'news' => ['articles' => Article::published()->latest('published_at')
                ->when($name === 'home', fn ($query) => $query->limit(3))->get(['title', 'slug', 'description', 'published_at'])],
            'admissions' => ['intakes' => Site::openIntakes(), 'canApply' => PublicForms::notice(Site::settings()) !== null],
            'careers' => ['vacancies' => Vacancy::open()->orderBy('closes_at')->get()],
            'contact' => $this->contactForm($request),
            default => [],
        };

        return $this->render($view, $page, ['name' => $name, ...$data]);
    }

    public function album(string $slug): Response
    {
        $album = Site::albums()[$slug] ?? abort(404);

        return $this->render('album', [
            ...$album,
            'path' => '/gallery/'.$slug,
            'parent' => 'gallery',
        ], compact('slug'));
    }

    public function albumImage(string $slug, int $index): BinaryFileResponse
    {
        $album = GalleryAlbum::published()->whereSlug($slug)->firstOrFail();
        $file = array_values($album->images)[$index]['file'] ?? null;
        abort_unless(is_string($file) && preg_match('~^gallery/[a-z0-9_-]+\.(jpe?g|png|webp)$~iD', $file, $matches), 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($file), 404);

        $mime = match (strtolower($matches[1])) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        };

        return response()->file($disk->path($file), [
            'Cache-Control' => 'public, no-cache',
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function article(string $slug): Response
    {
        $article = Article::published()->whereSlug($slug)->firstOrFail();

        return $this->render('article', [
            ...$article->only('title', 'description'),
            'path' => '/news/'.$slug,
            'parent' => 'news',
            'og_type' => 'article',
            'ready' => true,
        ], compact('article'));
    }

    public function vacancy(string $slug): Response
    {
        $vacancy = Vacancy::open()->whereSlug($slug)->firstOrFail();

        return $this->render('vacancy', [
            ...$vacancy->only('title', 'description'),
            'path' => '/careers/'.$slug,
            'parent' => 'careers',
            'ready' => true,
        ], [
            'vacancy' => $vacancy,
            'canApply' => PublicForms::notice(Site::settings()) !== null,
        ]);
    }

    private function contactForm(Request $request): array
    {
        $notice = PublicForms::notice(Site::settings());

        return [
            'notice' => $notice,
            'token' => $notice === null ? null : PublicForms::issue($request, SubmissionKind::Enquiry, $notice),
        ];
    }

    public function photo(string $photo, string $width): BinaryFileResponse
    {
        $photos = config('site.photos');
        abort_unless(Site::canShowPupilPhotos() && isset($photos[$photo]) && $photo !== 'campus', 404);

        abort_unless($width !== '1920' || ($photos[$photo]['large_width'] ?? null) === 1920, 404);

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
