<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $trees = [
            [
                'name' => 'Wedding Photography & Films',
                'slug' => 'weddings',
                'type' => 'mixed',
                'excerpt' => 'Ceremonies, portraits and films from the wedding day.',
                'children' => [
                    ['name' => 'Wedding Photography', 'slug' => 'wedding', 'home' => 1, 'excerpt' => 'The full wedding day, told in still photographs.'],
                    ['name' => 'Anand Karaj', 'slug' => 'anand-karaj', 'excerpt' => 'The Sikh wedding ceremony, photographed with patience.'],
                    ['name' => 'Hindu Wedding', 'slug' => 'hindu-wedding'],
                    ['name' => 'English Wedding', 'slug' => 'english-wedding'],
                    ['name' => 'Roka Ceremony', 'slug' => 'roka-ceremony'],
                    ['name' => 'Engagement Photography', 'slug' => 'engagement-photography'],
                    ['name' => 'Reception Photography', 'slug' => 'reception-photography'],
                    ['name' => 'Pre-Wedding Shoots', 'slug' => 'pre-wedding', 'home' => 2, 'excerpt' => 'Time with a couple before the wedding rush.'],
                    ['name' => 'Pre-Wedding Videos', 'slug' => 'pre-wedding-videos', 'type' => 'videos'],
                    ['name' => 'Couple Portraits', 'slug' => 'couple-portraits'],
                    ['name' => 'Bridal Shoots', 'slug' => 'bridal-shoots', 'home' => 3, 'excerpt' => 'Bridal portraits, jewellery and the quiet hour before the ceremony.'],
                    ['name' => 'Cinematic Wedding Films', 'slug' => 'cinematic-wedding-films', 'type' => 'videos'],
                    ['name' => 'E-Wedding Invitations', 'slug' => 'e-wedding-invitations', 'type' => 'mixed'],
                ],
            ],
            [
                'name' => 'Makeup & Beauty Photography',
                'slug' => 'makeup-beauty',
                'excerpt' => 'Beauty, bridal makeup and salon portraits.',
                'children' => [
                    ['name' => 'Makeup Shoots', 'slug' => 'makeup-shoots'],
                    ['name' => 'Bridal Makeup Shoots', 'slug' => 'bridal-makeup'],
                    ['name' => 'Makeup Artist Portfolios', 'slug' => 'makeup-artist-portfolios'],
                    ['name' => 'Beauty & Glamour Photography', 'slug' => 'beauty-glamour'],
                    ['name' => 'Salon Photography', 'slug' => 'salon-photography'],
                    ['name' => 'Hair & Makeup Close-ups', 'slug' => 'hair-makeup-closeups'],
                ],
            ],
            [
                'name' => 'Fashion & Model Photography',
                'slug' => 'fashion-model',
                'excerpt' => 'Editorial fashion, portfolios and solo portraits.',
                'children' => [
                    ['name' => 'Model Shoots', 'slug' => 'model-shoots', 'home' => 4, 'excerpt' => 'Portfolios and fashion pictures with room to move.'],
                    ['name' => 'Model Portfolios', 'slug' => 'model-portfolios'],
                    ['name' => 'Fashion Photography', 'slug' => 'fashion-photography'],
                    ['name' => 'Solo Shoots', 'slug' => 'solo-shoots'],
                ],
            ],
            [
                'name' => 'Baby & Family Photography',
                'slug' => 'baby-family',
                'home' => 5,
                'excerpt' => 'Babies, maternity and the family gathered together.',
                'children' => [
                    ['name' => 'Baby Shoots', 'slug' => 'baby-shoots'],
                    ['name' => 'Baby Portraits', 'slug' => 'baby-portraits'],
                    ['name' => 'Maternity Photography', 'slug' => 'maternity-photography'],
                    ['name' => 'Family Shoots', 'slug' => 'family-shoots'],
                    ['name' => 'Family Portraits', 'slug' => 'family-portraits'],
                ],
            ],
            [
                'name' => 'Events & Celebrations',
                'slug' => 'events',
                'excerpt' => 'Birthdays, anniversaries and private celebrations.',
                'children' => [
                    ['name' => 'Birthday Party Photography', 'slug' => 'birthday-photography', 'home' => 8, 'excerpt' => 'Birthday gatherings, cakes and the people who came.'],
                    ['name' => 'Birthday Highlights Videos', 'slug' => 'birthday-highlights', 'type' => 'videos'],
                    ['name' => 'Anniversary Events', 'slug' => 'anniversary-events'],
                    ['name' => 'Cultural Celebrations', 'slug' => 'cultural-celebrations'],
                    ['name' => 'Corporate Events', 'slug' => 'corporate-events'],
                    ['name' => 'Private Parties', 'slug' => 'private-parties'],
                ],
            ],
            [
                'name' => 'Commercial Photography',
                'slug' => 'commercial',
                'home' => 6,
                'excerpt' => 'Food, products, restaurants and brand pictures.',
                'children' => [
                    ['name' => 'Product Shoots', 'slug' => 'product-shoots'],
                    ['name' => 'Food Photography', 'slug' => 'food-photography'],
                    ['name' => 'Restaurant Photography', 'slug' => 'restaurant-photography'],
                    ['name' => 'Commercial Photography', 'slug' => 'commercial-photography'],
                    ['name' => 'Brand Photography', 'slug' => 'brand-photography'],
                    ['name' => 'Business Branding', 'slug' => 'business-branding'],
                    ['name' => 'Social Media Content', 'slug' => 'social-media-content'],
                    ['name' => 'Promotional Campaigns', 'slug' => 'promotional-campaigns'],
                ],
            ],
            [
                'name' => 'Videography & Cinematic Content',
                'slug' => 'videography',
                'type' => 'videos',
                'home' => 7,
                'excerpt' => 'Wedding films, highlights and promotional pictures that move.',
                'children' => [
                    ['name' => 'Cinematic Photography', 'slug' => 'cinematic-photography', 'type' => 'mixed'],
                    ['name' => 'Wedding Films', 'slug' => 'wedding-films', 'type' => 'videos'],
                    ['name' => 'Highlight Videos', 'slug' => 'highlight-videos', 'type' => 'videos'],
                    ['name' => 'Pre-Wedding Films', 'slug' => 'pre-wedding-films', 'type' => 'videos'],
                    ['name' => 'Drone Videography', 'slug' => 'drone-videography', 'type' => 'videos'],
                    ['name' => 'Song Shoots', 'slug' => 'song-shoots', 'type' => 'videos'],
                    ['name' => 'Music Videos', 'slug' => 'music-videos', 'type' => 'videos'],
                    ['name' => 'Reels', 'slug' => 'reels', 'type' => 'videos'],
                    ['name' => 'Promotional Videos', 'slug' => 'promotional-videos', 'type' => 'videos'],
                ],
            ],
        ];

        foreach ($trees as $index => $tree) {
            $parent = Category::query()->updateOrCreate(
                ['slug' => $tree['slug']],
                [
                    'name' => $tree['name'],
                    'type' => $tree['type'] ?? 'mixed',
                    'excerpt' => $tree['excerpt'] ?? null,
                    'description' => $tree['excerpt'] ?? null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'show_in_nav' => true,
                    'show_on_homepage' => isset($tree['home']),
                    'homepage_order' => $tree['home'] ?? 0,
                    'is_featured' => isset($tree['home']),
                ],
            );

            foreach ($tree['children'] as $childIndex => $child) {
                Category::query()->updateOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'parent_id' => $parent->id,
                        'name' => $child['name'],
                        'type' => $child['type'] ?? 'photos',
                        'excerpt' => $child['excerpt'] ?? null,
                        'description' => ($child['excerpt'] ?? null) ?: 'Photographs and films from '.$child['name'].', made with a cinematic, editorial eye.',
                        'sort_order' => $childIndex + 1,
                        'is_active' => true,
                        'show_in_nav' => true,
                        'show_on_homepage' => isset($child['home']),
                        'homepage_order' => $child['home'] ?? 0,
                        'is_featured' => isset($child['home']),
                    ],
                );
            }
        }
    }
}
