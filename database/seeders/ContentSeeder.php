<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Page;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()->updateOrCreate(['key' => 'about'], [
            'title' => 'About',
            'slug' => 'about',
            'meta_title' => 'About Ketan Grover',
            'meta_description' => 'Meet Ketan Grover, a photographer and visual storyteller working across weddings, portraits, fashion and film.',
            'content' => [
                'banner_title' => 'Photography for days worth keeping.',
                'biography' => 'Ketan Grover photographs weddings, families, fashion and commercial work with a cinematic, editorial eye. The work is unhurried: watch first, then frame what feels honest. This biography is starter copy and should be replaced with Ketan Grover’s own story.',
                'studio_story' => 'Ketan Grover Photography was built for celebrations and portraits that deserve more than a hurried album. Ketan works across Indian weddings, pre-wedding stories, beauty, fashion, families and brand pictures, with films cut to the rhythm of the day rather than a template.',
                'philosophy' => 'Photography is not just about pictures. It is about preserving feelings. We stay close enough to notice a look across a room, and far enough to let the day unfold.',
                'mission' => 'To make photographs and films that still feel like the people in them, years after the flowers have gone.',
                'vision' => 'Photography recognised for quiet, luxurious storytelling across weddings, portraits and commercial work.',
                'journey' => 'Ketan’s journey is yours to write. Add the real path, cities and turning points from the About page in the admin panel. No invented milestones are published here.',
                'approach' => 'We plan the light, then leave room for what nobody planned. Direction is gentle. Editing is strict.',
                'equipment' => '',
            ],
        ]);

        Page::query()->updateOrCreate(['key' => 'privacy'], [
            'title' => 'Privacy Policy',
            'slug' => 'privacy',
            'meta_title' => 'Privacy Policy',
            'content' => ['body' => "This is starter privacy copy for Ketan Grover Photography and should be reviewed before launch.\n\nEnquiries sent through the website are stored so our team can reply. They include your name, email, phone number, event details and message. We do not sell this information.\n\nPhotographs of clients are published only with permission. You may ask for an enquiry to be updated or removed by emailing us.\n\nThe site may use analytics if a measurement ID is added in settings. Replace this page with a policy prepared for Ketan Grover Photography."],
        ]);

        Page::query()->updateOrCreate(['key' => 'terms'], [
            'title' => 'Terms & Conditions',
            'slug' => 'terms',
            'meta_title' => 'Terms & Conditions',
            'content' => ['body' => "These are starter terms for Ketan Grover Photography and are not a substitute for professional advice.\n\nBookings are confirmed only after Ketan Grover Photography accepts an enquiry and any retainer that is agreed in writing. Dates are held once that confirmation is sent.\n\nCopyright in the photographs and films remains with Ketan Grover Photography unless a written agreement says otherwise. Clients receive an agreed licence for personal use.\n\nReplace this page with the correct booking terms before taking paid work through the website."],
        ]);

        $sections = [
            ['key' => 'hero', 'eyebrow' => 'Professional Photographer & Visual Storyteller', 'heading' => 'Capturing Moments. Creating Timeless Memories.', 'sort_order' => 1, 'content' => []],
            ['key' => 'introduction', 'eyebrow' => 'About Us', 'heading' => "Photography Is Not Just About Pictures. It's About Preserving Feelings.", 'sort_order' => 2, 'content' => [
                'body' => 'Ketan Grover photographs weddings, portraits and fashion, and creates films. We work quietly, watch the light, and stay with a moment until it feels true.',
                'signature' => 'Ketan Grover',
                'link_label' => 'About Us',
                'link_url' => '/about',
            ]],
            ['key' => 'categories', 'eyebrow' => 'Collections', 'heading' => 'Popular Photography', 'sort_order' => 3, 'content' => ['intro' => 'Eight ways into the archive. Every collection can be reordered from the admin panel.']],
            ['key' => 'portfolio', 'eyebrow' => 'Selected work', 'heading' => 'Featured Portfolio', 'sort_order' => 4, 'content' => []],
            ['key' => 'films', 'eyebrow' => 'Films', 'heading' => 'Cinematic Films', 'sort_order' => 5, 'content' => ['intro' => 'Wedding films, highlights and promotional pictures that move. Press play only when you want the film.']],
            ['key' => 'photographer', 'eyebrow' => 'The photographer', 'heading' => 'Ketan Grover', 'sort_order' => 6, 'content' => [
                'body' => 'The photographs begin with attention. Ketan Grover looks for the gesture that explains the room: a parent’s hand, the pause before a vow, the laugh that was not posed.',
                'link_label' => 'Learn More',
            ]],
            ['key' => 'services', 'eyebrow' => 'Services', 'heading' => 'What we photograph', 'sort_order' => 7, 'content' => []],
            ['key' => 'testimonials', 'eyebrow' => 'Kind words', 'heading' => 'Client Notes', 'sort_order' => 8, 'content' => []],
            ['key' => 'instagram', 'eyebrow' => 'Instagram', 'heading' => 'Follow Ketan Grover', 'sort_order' => 9, 'content' => []],
            ['key' => 'booking', 'eyebrow' => 'Book a shoot', 'heading' => "Let's Create Something Beautiful.", 'sort_order' => 10, 'content' => [
                'body' => 'Every picture tells a story. Let us capture yours.',
            ]],
        ];

        foreach ($sections as $section) {
            HomepageSection::query()->updateOrCreate(
                ['key' => $section['key']],
                $section + ['is_enabled' => true],
            );
        }

        $services = [
            ['title' => 'Wedding Photography & Films', 'slug' => 'weddings', 'category' => 'weddings'],
            ['title' => 'Makeup & Beauty Photography', 'slug' => 'makeup-beauty', 'category' => 'makeup-beauty'],
            ['title' => 'Fashion & Model Photography', 'slug' => 'fashion-model', 'category' => 'fashion-model'],
            ['title' => 'Baby & Family Photography', 'slug' => 'baby-family', 'category' => 'baby-family'],
            ['title' => 'Events & Celebrations', 'slug' => 'events', 'category' => 'events'],
            ['title' => 'Commercial Photography', 'slug' => 'commercial', 'category' => 'commercial'],
            ['title' => 'Videography & Cinematic Content', 'slug' => 'videography', 'category' => 'videography'],
        ];

        foreach ($services as $index => $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                [
                    'title' => $service['title'],
                    'category_id' => Category::query()->where('slug', $service['category'])->value('id'),
                    'description' => 'A considered '.$service['title'].' service, shaped around the people, the place and the pace of the day.',
                    'cta_label' => 'Enquire',
                    'cta_url' => '/contact',
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }

        $quotes = [
            ['Aanya & Rohan', 'Wedding', 'They noticed the parts of the day we would have missed. The photographs feel like the room, not a performance.'],
            ['Meher Kapoor', 'Bridal portrait', 'Quiet direction, beautiful light, and pictures I still want to look at.'],
            ['The Malhotra family', 'Family portrait', 'Nobody was asked to freeze. The pictures still feel like us.'],
            ['Leela Studio', 'Commercial', 'The food and the room were photographed with the same care as a portrait.'],
        ];

        foreach ($quotes as $index => [$name, $event, $review]) {
            Testimonial::query()->updateOrCreate(
                ['client_name' => $name],
                [
                    'review' => $review,
                    'event_type' => $event,
                    'rating' => 5,
                    'is_sample' => true,
                    'is_approved' => true,
                    'is_featured' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
