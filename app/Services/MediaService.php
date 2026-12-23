<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaService
{
    public function __construct(
        private ImageProcessor $images,
        private VideoUrlParser $videos,
        private ActivityLogger $activity,
    ) {}

    public function storeImages(array $files, array $data): array
    {
        $created = [];

        foreach (array_values($files) as $index => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $title = count($files) > 1
                ? trim($data['title'].' '.(string) ($index + 1))
                : $data['title'];

            $created[] = $this->storeImage($file, array_merge($data, ['title' => $title]));
        }

        return $created;
    }

    public function storeImage(UploadedFile $file, array $data): Media
    {
        $this->assertSafeUpload($file, ['image/jpeg', 'image/png', 'image/webp']);
        $processed = $this->images->store($file, 'library');

        $media = Media::query()->create(array_merge([
            'type' => 'image',
            'title' => $data['title'],
            'slug' => Media::uniqueSlug($data['title']),
            'description' => $data['description'] ?? null,
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'show_in_instagram' => (bool) ($data['show_in_instagram'] ?? false),
            'is_behind_the_scenes' => (bool) ($data['is_behind_the_scenes'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ], $this->processedImageAttributes($processed)));

        $media->categories()->sync($data['category_ids'] ?? []);

        $this->activity->log('media.created', $media, ['title' => $media->title]);

        return $media->refresh();
    }

    public function updateImage(Media $media, array $data, ?UploadedFile $replacement = null): Media
    {
        if ($replacement) {
            $this->assertSafeUpload($replacement, ['image/jpeg', 'image/png', 'image/webp']);
            $this->deleteFiles($media);
            $this->processImage($media, $replacement);
        }

        $media->fill([
            'title' => $data['title'],
            'slug' => Media::uniqueSlug($data['slug'] ?: $data['title'], $media->id),
            'description' => $data['description'] ?? null,
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? false),
            'show_in_instagram' => (bool) ($data['show_in_instagram'] ?? false),
            'is_behind_the_scenes' => (bool) ($data['is_behind_the_scenes'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ])->save();

        $media->categories()->sync($data['category_ids'] ?? []);
        $this->activity->log('media.updated', $media, ['title' => $media->title]);

        return $media;
    }

    public function storeVideo(array $data, ?UploadedFile $file = null, ?UploadedFile $thumbnail = null): Media
    {
        $provider = $data['video_provider'];
        $embed = null;
        $videoPath = null;
        $disk = config('studio.media_disk', 'public');

        if ($provider === 'upload') {
            if (! $file) {
                throw ValidationException::withMessages(['video' => 'Choose an MP4 video to upload.']);
            }

            $this->assertSafeUpload($file, ['video/mp4']);
            $videoPath = $file->storeAs('videos', Str::uuid().'.mp4', $disk);
        } else {
            $embed = $this->videos->parse($data['video_url'] ?? null);

            if (! $embed || $embed['provider'] !== $provider) {
                throw ValidationException::withMessages([
                    'video_url' => 'Enter a valid '.$provider.' link.',
                ]);
            }
        }

        $thumbPath = null;

        if ($thumbnail) {
            $this->assertSafeUpload($thumbnail, ['image/jpeg', 'image/png', 'image/webp']);
            $processed = $this->images->store($thumbnail, 'video-thumbnails');
            $thumbPath = $this->images->largestPath($processed);
        }

        $media = Media::query()->create([
            'type' => 'video',
            'title' => $data['title'],
            'slug' => Media::uniqueSlug($data['title']),
            'description' => $data['description'] ?? null,
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'disk' => $disk,
            'original_disk' => $disk,
            'original_path' => $videoPath,
            'mime' => $file?->getMimeType(),
            'extension' => 'mp4',
            'size' => $file?->getSize() ?? 0,
            'video_provider' => $provider,
            'video_url' => $embed['url'] ?? $videoPath,
            'video_embed_id' => $embed['id'] ?? null,
            'thumbnail_path' => $thumbPath,
            'status' => 'ready',
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? false),
            'is_sample' => (bool) ($data['is_sample'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $media->categories()->sync($data['category_ids'] ?? []);
        $this->activity->log('video.created', $media, ['title' => $media->title]);

        return $media;
    }

    public function updateVideo(Media $media, array $data, ?UploadedFile $file = null, ?UploadedFile $thumbnail = null): Media
    {
        $provider = $data['video_provider'];

        if ($provider === 'upload' && $file) {
            $this->assertSafeUpload($file, ['video/mp4']);
            if ($media->original_path) {
                Storage::disk($media->disk)->delete($media->original_path);
            }
            $path = $file->storeAs('videos', Str::uuid().'.mp4', $media->disk);
            $media->original_path = $path;
            $media->video_url = $path;
            $media->video_embed_id = null;
            $media->mime = $file->getMimeType();
            $media->size = $file->getSize() ?: 0;
        }

        if ($provider !== 'upload') {
            $embed = $this->videos->parse($data['video_url'] ?? null);

            if (! $embed || $embed['provider'] !== $provider) {
                throw ValidationException::withMessages([
                    'video_url' => 'Enter a valid '.$provider.' link.',
                ]);
            }

            $media->video_url = $embed['url'];
            $media->video_embed_id = $embed['id'];
        }

        if ($thumbnail) {
            $this->assertSafeUpload($thumbnail, ['image/jpeg', 'image/png', 'image/webp']);
            $processed = $this->images->store($thumbnail, 'video-thumbnails');
            $media->thumbnail_path = $this->images->largestPath($processed);
        }

        $media->fill([
            'title' => $data['title'],
            'slug' => Media::uniqueSlug($data['slug'] ?: $data['title'], $media->id),
            'description' => $data['description'] ?? null,
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'video_provider' => $provider,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ])->save();

        $media->categories()->sync($data['category_ids'] ?? []);
        $this->activity->log('video.updated', $media, ['title' => $media->title]);

        return $media;
    }

    public function bulk(array $ids, string $action, ?array $categoryIds = null): int
    {
        $items = Media::query()->whereIn('id', $ids)->get();

        DB::transaction(function () use ($items, $ids, $action, $categoryIds) {
            foreach ($items as $media) {
                match ($action) {
                    'feature' => $media->update(['is_featured' => true]),
                    'unfeature' => $media->update(['is_featured' => false]),
                    'activate' => $media->update(['is_active' => true]),
                    'deactivate' => $media->update(['is_active' => false]),
                    'delete' => $media->delete(),
                    'assign' => $media->categories()->syncWithoutDetaching($categoryIds ?? []),
                    'move' => $media->categories()->sync($categoryIds ?? []),
                    default => null,
                };
            }

            if ($action === 'feature') {
                $heroMedia = $items->firstWhere('id', (int) $ids[0]);

                if ($heroMedia instanceof Media) {
                    $this->setHomepageHero($heroMedia);
                }
            }
        });

        $this->activity->log('media.bulk', null, ['action' => $action, 'ids' => $ids]);

        return $items->count();
    }

    private function setHomepageHero(Media $media): void
    {
        $imagePath = $this->images->largestPath(['variants' => $media->variants ?? []]);

        if (! $imagePath) {
            return;
        }

        $slide = HeroSlide::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        $slide ??= new HeroSlide([
            'primary_label' => 'Explore Portfolio',
            'primary_url' => '/photos',
            'secondary_label' => 'Book a Shoot',
            'secondary_url' => '/contact',
            'sort_order' => 0,
        ]);

        $slide->fill([
            'image_path' => $imagePath,
            'mobile_image_path' => $imagePath,
            'alt_text' => $media->alt_text ?: $media->title,
            'is_active' => true,
        ])->save();
    }

    public function processImage(Media $media, UploadedFile|string $source): void
    {
        $processed = $this->images->store($source, 'library');

        $media->fill($this->processedImageAttributes($processed))->save();
    }

    private function processedImageAttributes(array $processed): array
    {
        return [
            'disk' => $processed['disk'],
            'original_disk' => $processed['original_disk'],
            'original_path' => $processed['original_path'],
            'variants' => $processed['variants'],
            'blur_data' => $processed['blur_data'],
            'width' => $processed['width'],
            'height' => $processed['height'],
            'size' => $processed['size'],
            'mime' => $processed['mime'],
            'extension' => $processed['extension'],
            'status' => 'ready',
        ];
    }

    public function deleteFiles(Media $media): void
    {
        $this->images->deleteStored($media->original_disk, $media->original_path);

        foreach ($media->variants ?? [] as $path) {
            $this->images->deleteStored($media->disk, $path);
        }

        $this->images->deleteStored($media->disk, $media->thumbnail_path);

        if ($media->isVideo() && $media->video_provider === 'upload') {
            $this->images->deleteStored($media->disk, $media->original_path);
        }
    }

    public function forceDelete(Media $media): void
    {
        $this->deleteFiles($media);
        $media->forceDelete();
        $this->activity->log('media.force_deleted', null, ['title' => $media->title]);
    }

    private function assertSafeUpload(UploadedFile $file, array $allowedMimes): void
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $blocked = ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'exe', 'js', 'html', 'htm', 'svg', 'shtml'];

        if (in_array($extension, $blocked, true) || str_contains($file->getClientOriginalName(), "\0")) {
            throw ValidationException::withMessages([
                'file' => 'This file type is not allowed.',
            ]);
        }

        $mime = $file->getMimeType();

        if (! in_array($mime, $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'file' => 'The file must be a '.implode(', ', $allowedMimes).' file.',
            ]);
        }
    }
}
