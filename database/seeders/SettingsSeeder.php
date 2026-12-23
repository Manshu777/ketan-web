<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\SocialLink;
use App\Support\SiteDefaults;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteDefaults::all() as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['group' => 'general', 'value' => $value],
            );
        }

        $links = [
            ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/', 'sort_order' => 1],
            ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/', 'sort_order' => 2],
            ['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/', 'sort_order' => 3],
            ['platform' => 'whatsapp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/910000000000', 'sort_order' => 4],
        ];

        foreach ($links as $link) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $link['platform']],
                $link + ['is_active' => true],
            );
        }
    }
}
