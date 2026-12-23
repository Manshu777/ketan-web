<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Service;
use App\Services\ImageProcessor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SampleMediaSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->runningUnitTests() || ! is_dir(database_path('seeders/fixtures'))) {
            return;
        }

        $images = new ImageProcessor;
        $library = [];

        $files = [
            'owner.jpg' => ['title' => 'Ketan Grover portrait', 'alt' => 'Sample portrait of Ketan Grover. Replace this photograph.'],
            'wedding-1.jpg' => ['title' => 'Wedding ceremony', 'alt' => 'Sample wedding ceremony photograph'],
            'wedding-2.jpg' => ['title' => 'Wedding celebration', 'alt' => 'Sample wedding celebration photograph'],
            'wedding-3.jpg' => ['title' => 'Couple on the wedding day', 'alt' => 'Sample wedding couple photograph'],
            'bride.jpg' => ['title' => 'Bridal portrait', 'alt' => 'Sample bridal portrait'],
            'indian-wedding.jpg' => ['title' => 'Wedding rituals', 'alt' => 'Sample wedding ritual photograph'],
            'ceremony.jpg' => ['title' => 'Ceremony details', 'alt' => 'Sample ceremony photograph'],
            'rings.jpg' => ['title' => 'Wedding rings', 'alt' => 'Sample photograph of wedding rings'],
            'tablescape.jpg' => ['title' => 'Reception table', 'alt' => 'Sample reception table photograph'],
            'couple.jpg' => ['title' => 'Pre-wedding portrait', 'alt' => 'Sample pre-wedding couple portrait'],
            'details.jpg' => ['title' => 'Couple walking', 'alt' => 'Sample couple photograph'],
            'portrait.jpg' => ['title' => 'Editorial portrait', 'alt' => 'Sample editorial portrait'],
            'makeup.jpg' => ['title' => 'Makeup preparation', 'alt' => 'Sample makeup photograph'],
            'beauty.jpg' => ['title' => 'Beauty portrait', 'alt' => 'Sample beauty photograph'],
            'fashion.jpg' => ['title' => 'Fashion editorial', 'alt' => 'Sample fashion photograph'],
            'model.jpg' => ['title' => 'Model portrait', 'alt' => 'Sample model photograph'],
            'baby.jpg' => ['title' => 'Baby portrait', 'alt' => 'Sample baby photograph'],
            'family.jpg' => ['title' => 'Family portrait', 'alt' => 'Sample family photograph'],
            'maternity.jpg' => ['title' => 'Maternity portrait', 'alt' => 'Sample maternity photograph'],
            'birthday.jpg' => ['title' => 'Birthday celebration', 'alt' => 'Sample birthday photograph'],
            'food.jpg' => ['title' => 'Food photograph', 'alt' => 'Sample food photograph'],
            'restaurant.jpg' => ['title' => 'Restaurant interior', 'alt' => 'Sample restaurant photograph'],
            'product.jpg' => ['title' => 'Product still', 'alt' => 'Sample product photograph'],
            'cinema.jpg' => ['title' => 'Cinematic still', 'alt' => 'Sample cinematic photograph'],
        ];

        $groups = [
            'owner.jpg' => ['weddings'],
            'wedding-1.jpg' => ['wedding', 'hindu-wedding', 'weddings', 'reception-photography'],
            'wedding-2.jpg' => ['wedding', 'english-wedding', 'anand-karaj', 'cultural-celebrations'],
            'wedding-3.jpg' => ['wedding', 'engagement-photography', 'couple-portraits'],
            'bride.jpg' => ['bridal-shoots', 'bridal-makeup', 'wedding'],
            'indian-wedding.jpg' => ['hindu-wedding', 'anand-karaj', 'roka-ceremony', 'wedding'],
            'ceremony.jpg' => ['wedding', 'english-wedding', 'reception-photography'],
            'rings.jpg' => ['wedding', 'engagement-photography', 'e-wedding-invitations'],
            'tablescape.jpg' => ['reception-photography', 'private-parties', 'anniversary-events'],
            'couple.jpg' => ['pre-wedding', 'couple-portraits', 'pre-wedding-films'],
            'details.jpg' => ['pre-wedding', 'couple-portraits', 'cinematic-photography'],
            'portrait.jpg' => ['solo-shoots', 'model-portfolios', 'beauty-glamour'],
            'makeup.jpg' => ['makeup-shoots', 'hair-makeup-closeups', 'salon-photography', 'makeup-artist-portfolios'],
            'beauty.jpg' => ['beauty-glamour', 'makeup-shoots', 'bridal-makeup'],
            'fashion.jpg' => ['fashion-photography', 'model-shoots', 'social-media-content'],
            'model.jpg' => ['model-shoots', 'model-portfolios', 'solo-shoots'],
            'baby.jpg' => ['baby-shoots', 'baby-portraits', 'baby-family'],
            'family.jpg' => ['family-shoots', 'family-portraits', 'baby-family'],
            'maternity.jpg' => ['maternity-photography', 'baby-family'],
            'birthday.jpg' => ['birthday-photography', 'events', 'private-parties'],
            'food.jpg' => ['food-photography', 'commercial', 'promotional-campaigns'],
            'restaurant.jpg' => ['restaurant-photography', 'commercial-photography', 'brand-photography'],
            'product.jpg' => ['product-shoots', 'business-branding', 'commercial'],
            'cinema.jpg' => ['cinematic-photography', 'videography', 'corporate-events'],
        ];

        $order = 1;

        foreach ($files as $file => $meta) {
            $source = database_path('seeders/fixtures/'.$file);

            if (! is_file($source)) {
                continue;
            }

            $processed = $images->store($source, 'library');
            $library[$file] = $processed;
            $featured = ! in_array($file, ['rings.jpg', 'tablescape.jpg', 'product.jpg', 'birthday.jpg', 'makeup.jpg', 'details.jpg', 'ceremony.jpg', 'owner.jpg'], true);

            $media = Media::query()->updateOrCreate(
                ['slug' => Str::slug($meta['title'])],
                [
                    'type' => 'image',
                    'title' => $meta['title'],
                    'description' => 'Sample photograph for the portfolio archive. Replace it before launch.',
                    'alt_text' => $meta['alt'],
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
                    'is_featured' => $featured,
                    'is_active' => true,
                    'is_sample' => true,
                    'show_in_instagram' => in_array($file, ['bride.jpg', 'couple.jpg', 'fashion.jpg', 'model.jpg', 'wedding-1.jpg', 'family.jpg', 'food.jpg', 'portrait.jpg'], true),
                    'is_behind_the_scenes' => in_array($file, ['makeup.jpg', 'ceremony.jpg', 'details.jpg', 'cinema.jpg'], true),
                    'sort_order' => $order++,
                ],
            );

            $ids = Category::query()->whereIn('slug', $groups[$file] ?? [])->pluck('id');
            $media->categories()->sync($ids);
        }

        foreach (Category::query()->whereNull('cover_path')->get() as $category) {
            $cover = $category->media()->where('type', 'image')->first();

            if (! $cover && $category->parent_id === null) {
                $cover = Media::query()->whereHas('categories', fn ($query) => $query->where('parent_id', $category->id))->first();
            }

            if ($cover) {
                $category->update(['cover_path' => $images->largestPath(['variants' => $cover->variants])]);
            }
        }

        $this->hero($images, $library);
        $this->videos($library);
        $this->serviceImages();
    }

    private function hero(ImageProcessor $images, array $library): void
    {
        $slides = [
            ['file' => 'owner.jpg', 'eyebrow' => 'Professional Photographer & Visual Storyteller', 'heading' => 'Capturing Moments. Creating Timeless Memories.', 'description' => 'Ketan Grover photographs weddings, portraits, fashion and films with a quiet, cinematic eye. The portrait on this slide is a sample and should be replaced with his own photograph.', 'order' => 1],
            ['file' => 'wedding-1.jpg', 'eyebrow' => 'Weddings', 'heading' => 'The day, held still.', 'description' => 'Ceremonies, families and the small gestures between the big moments.', 'order' => 2],
            ['file' => 'cinema.jpg', 'eyebrow' => 'Films', 'heading' => 'Light, movement, memory.', 'description' => 'Cinematic films for weddings, celebrations and brands.', 'order' => 3],
        ];

        foreach ($slides as $slide) {
            $path = isset($library[$slide['file']])
                ? $images->largestPath($library[$slide['file']])
                : null;

            HeroSlide::query()->updateOrCreate(
                ['heading' => $slide['heading']],
                [
                    'eyebrow' => $slide['eyebrow'],
                    'description' => $slide['description'],
                    'image_path' => $path,
                    'alt_text' => 'Sample hero photograph. Replace before launch.',
                    'primary_label' => 'Explore Portfolio',
                    'primary_url' => '/photos',
                    'secondary_label' => 'Book a Shoot',
                    'secondary_url' => '/contact',
                    'is_active' => true,
                    'is_sample' => true,
                    'sort_order' => $slide['order'],
                ],
            );
        }
    }

    private function videos(array $library): void
    {
        $disk = config('studio.media_disk', 'public');
        $source = database_path('seeders/fixtures/sample-reel.mp4');
        $posters = [
            'Wedding film' => ['wedding-films', 'cinematic-wedding-films', 'highlight-videos', 'poster' => 'wedding-1.jpg'],
            'Pre-wedding film' => ['pre-wedding-films', 'pre-wedding-videos', 'poster' => 'couple.jpg'],
            'Birthday highlights' => ['birthday-highlights', 'poster' => 'birthday.jpg'],
            'Music film' => ['music-videos', 'song-shoots', 'poster' => 'cinema.jpg'],
            'Promotional film' => ['promotional-videos', 'reels', 'drone-videography', 'poster' => 'fashion.jpg'],
        ];

        $order = 1;

        foreach ($posters as $title => $slugs) {
            $posterFile = $slugs['poster'];
            unset($slugs['poster']);
            $path = 'videos/sample-'.Str::slug($title).'.mp4';

            if (is_file($source)) {
                Storage::disk($disk)->put($path, file_get_contents($source));
            }

            $poster = isset($library[$posterFile])
                ? app(ImageProcessor::class)->largestPath($library[$posterFile])
                : null;

            $media = Media::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'type' => 'video',
                    'title' => $title,
                'description' => 'Sample film. Upload Ketan Grover’s own film before launch.',
                    'alt_text' => 'Sample film thumbnail',
                    'disk' => $disk,
                    'original_disk' => $disk,
                    'original_path' => $path,
                    'video_provider' => 'upload',
                    'video_url' => $path,
                    'thumbnail_path' => $poster,
                    'status' => 'ready',
                    'is_featured' => $order === 1,
                    'is_active' => true,
                    'is_sample' => true,
                    'sort_order' => $order++,
                    'mime' => 'video/mp4',
                    'extension' => 'mp4',
                    'size' => is_file($source) ? filesize($source) : 0,
                ],
            );

            $media->categories()->sync(Category::query()->whereIn('slug', $slugs)->pluck('id'));
        }

        Media::query()->updateOrCreate(
            ['slug' => 'sample-youtube-link'],
            [
                'type' => 'video',
                'title' => 'Sample YouTube link',
                'description' => 'Inactive example of a YouTube film. Publish it only after replacing the link with Ketan Grover’s own video.',
                'alt_text' => 'Sample YouTube thumbnail',
                'disk' => $disk,
                'original_disk' => $disk,
                'video_provider' => 'youtube',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'video_embed_id' => 'aqz-KE-bpKQ',
                'thumbnail_path' => isset($library['cinema.jpg']) ? app(ImageProcessor::class)->largestPath($library['cinema.jpg']) : null,
                'status' => 'ready',
                'is_active' => false,
                'is_sample' => true,
                'sort_order' => 20,
            ],
        );

        Media::query()->updateOrCreate(
            ['slug' => 'sample-vimeo-link'],
            [
                'type' => 'video',
                'title' => 'Sample Vimeo link',
                'description' => 'Inactive example of a Vimeo film. Replace the link before publishing.',
                'alt_text' => 'Sample Vimeo thumbnail',
                'disk' => $disk,
                'original_disk' => $disk,
                'video_provider' => 'vimeo',
                'video_url' => 'https://vimeo.com/76979871',
                'video_embed_id' => '76979871',
                'status' => 'ready',
                'is_active' => false,
                'is_sample' => true,
                'sort_order' => 21,
            ],
        );
    }

    private function serviceImages(): void
    {
        $map = [
            'weddings' => 'wedding-1.jpg',
            'makeup-beauty' => 'beauty.jpg',
            'fashion-model' => 'fashion.jpg',
            'baby-family' => 'family.jpg',
            'events' => 'birthday.jpg',
            'commercial' => 'food.jpg',
            'videography' => 'cinema.jpg',
        ];

        foreach ($map as $slug => $file) {
            $media = Media::query()->where('slug', Str::slug(match ($file) {
                'wedding-1.jpg' => 'Wedding ceremony',
                'beauty.jpg' => 'Beauty portrait',
                'fashion.jpg' => 'Fashion editorial',
                'family.jpg' => 'Family portrait',
                'birthday.jpg' => 'Birthday celebration',
                'food.jpg' => 'Food photograph',
                'cinema.jpg' => 'Cinematic still',
                default => '',
            }))->first();

            if ($media) {
                Service::query()->where('slug', $slug)->update([
                    'image_path' => app(ImageProcessor::class)->largestPath(['variants' => $media->variants]),
                ]);
            }
        }
    }
}
