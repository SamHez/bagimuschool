<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SchoolGallerySeeder extends Seeder
{
    public function run(): void
    {
        $slug = 'school-life-in-pictures';
        $album = GalleryAlbum::whereSlug($slug)->firstOrNew();
        if ($album->exists && ! $album->preview_only) {
            return;
        }

        $source = config("site.albums.$slug");
        $photos = array_unique([...$source['photos'], ...config('site.albums.a-day-at-bagimu.photos')]);
        $disk = Storage::disk('local');
        $images = [];

        foreach ($photos as $photo) {
            $file = "gallery/bagimu-$photo.webp";
            if (! $disk->exists($file)) {
                $contents = file_get_contents(resource_path("school-photos/$photo-960.webp"));
                if ($contents === false || ! $disk->put($file, $contents)) {
                    throw new RuntimeException("Could not import school gallery photo $photo.");
                }
            }

            $images[] = ['file' => $file, 'alt' => config("site.photos.$photo.alt")];
        }

        $album->fill([
            'slug' => $slug,
            'title' => $source['title'],
            'description' => $source['description'],
            'images' => $images,
            'photos_approved' => true,
            'state' => 'published',
            'preview_only' => false,
            'requires_site_photo_approval' => true,
        ])->save();
    }
}
