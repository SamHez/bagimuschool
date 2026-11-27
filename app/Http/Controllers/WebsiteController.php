<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WebsiteController extends Controller
{
    public function page(Request $request): Response
    {
        $name = $request->route()->getName();
        $page = Site::pages()[$name];
        $view = match ($name) {
            'early-years', 'primary' => 'programme',
            'admissions-apply', 'privacy' => 'information',
            default => $name,
        };

        return $this->render($view, $page, ['name' => $name]);
    }

    public function album(string $slug): Response
    {
        $album = Site::albums()[$slug] ?? abort(404);

        return $this->render('album', [
            ...$album,
            'path' => '/gallery/'.$slug,
            'parent' => 'gallery',
            'ready' => config('site.pupil_photos_approved'),
        ]);
    }

    public function article(string $slug): Response
    {
        $article = config('site.articles')[$slug] ?? abort(404);

        return $this->render('article', [
            ...$article,
            'path' => '/news/'.$slug,
            'parent' => 'news',
            'ready' => true,
        ]);
    }

    public function vacancy(string $slug): Response
    {
        $vacancy = config('site.vacancies')[$slug] ?? abort(404);

        return $this->render('vacancy', [
            ...$vacancy,
            'path' => '/careers/'.$slug,
            'parent' => 'careers',
            'ready' => true,
        ]);
    }

    public function vacancyApply(string $slug): Response
    {
        $vacancy = config('site.vacancies')[$slug] ?? abort(404);

        return $this->render('information', [
            'title' => 'Apply for '.$vacancy['title'],
            'description' => 'Contact Bagimu to enquire about this vacancy.',
            'path' => '/careers/'.$slug.'/apply',
            'parent' => 'careers',
            'ready' => false,
        ], ['name' => 'vacancy-apply']);
    }

    public function photo(string $photo, string $width): BinaryFileResponse
    {
        $photos = config('site.photos');
        abort_unless(Site::canShowPupilPhotos() && isset($photos[$photo]) && $photo !== 'campus', 404);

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
