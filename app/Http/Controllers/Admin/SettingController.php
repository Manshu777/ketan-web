<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Services\ActivityLogger;
use App\Services\ImageProcessor;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Site $site): View
    {
        $this->authorize('update', Setting::class);

        return view('admin.settings.edit', [
            'settings' => $site->all(),
            'socialLinks' => SocialLink::query()->orderBy('sort_order')->get(),
            'privacy' => Page::query()->firstWhere('key', 'privacy'),
            'terms' => Page::query()->firstWhere('key', 'terms'),
            'hasInstagramToken' => filled($site->get('instagram_token')),
        ]);
    }

    public function update(Request $request, ImageProcessor $images, ActivityLogger $activity, Site $site): RedirectResponse
    {
        $this->authorize('update', Setting::class);

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'owner_role' => ['nullable', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'hours' => ['nullable', 'string', 'max:255'],
            'footer_text' => ['nullable', 'string', 'max:2000'],
            'copyright_name' => ['nullable', 'string', 'max:160'],
            'maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'ga_measurement_id' => ['nullable', 'string', 'max:40'],
            'gsc_verification' => ['nullable', 'string', 'max:120'],
            'notify_email' => ['nullable', 'email', 'max:180'],
            'instagram_token' => ['nullable', 'string', 'max:2000'],
            'color_ink' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_ink_soft' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_gold' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_ivory' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_beige' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'color_muted' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'stat_1_label' => ['nullable', 'string', 'max:80'],
            'stat_1_value' => ['nullable', 'string', 'max:40'],
            'stat_2_label' => ['nullable', 'string', 'max:80'],
            'stat_2_value' => ['nullable', 'string', 'max:40'],
            'stat_3_label' => ['nullable', 'string', 'max:80'],
            'stat_3_value' => ['nullable', 'string', 'max:40'],
            'privacy' => ['nullable', 'string', 'max:20000'],
            'terms' => ['nullable', 'string', 'max:20000'],
            'logo_light_file' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'logo_dark_file' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'favicon_file' => ['nullable', 'file', 'mimetypes:image/png,image/webp,image/x-icon,image/vnd.microsoft.icon', 'max:2048'],
            'social' => ['nullable', 'array'],
            'social.*.url' => ['nullable', 'string', 'max:255'],
            'social.*.label' => ['nullable', 'string', 'max:80'],
        ]);

        DB::transaction(function () use ($request, $data, $images) {
            $skip = ['privacy', 'terms', 'instagram_token', 'logo_light_file', 'logo_dark_file', 'favicon_file', 'social'];

            foreach ($data as $key => $value) {
                if (in_array($key, $skip, true)) {
                    continue;
                }

                Setting::query()->updateOrCreate(
                    ['key' => $key],
                    ['group' => $this->groupFor($key), 'value' => $value],
                );
            }

            Setting::query()->updateOrCreate(
                ['key' => 'notify_enquiries'],
                ['group' => 'email', 'value' => $request->boolean('notify_enquiries') ? '1' : '0'],
            );

            if (filled($data['instagram_token'] ?? null)) {
                Setting::query()->updateOrCreate(
                    ['key' => 'instagram_token'],
                    ['group' => 'integrations', 'value' => Crypt::encryptString($data['instagram_token'])],
                );
            }

            foreach (['logo_light_file' => 'logo_light', 'logo_dark_file' => 'logo_dark', 'favicon_file' => 'favicon'] as $input => $key) {
                if ($request->file($input)) {
                    Setting::query()->updateOrCreate(
                        ['key' => $key],
                        ['group' => 'brand', 'value' => $images->storePublicFile($request->file($input), 'branding')],
                    );
                }
            }

            foreach ($request->input('social', []) as $id => $link) {
                SocialLink::query()->whereKey($id)->update([
                    'label' => $link['label'] ?? '',
                    'url' => $link['url'] ?? null,
                    'is_active' => $request->boolean('social.'.$id.'.is_active'),
                ]);
            }

            foreach (['privacy' => 'Privacy Policy', 'terms' => 'Terms & Conditions'] as $key => $title) {
                Page::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'title' => $title,
                        'slug' => $key === 'privacy' ? 'privacy' : 'terms',
                        'content' => ['body' => $data[$key] ?? ''],
                    ],
                );
            }
        });

        $site->flush();
        $activity->log('settings.updated');

        return back()->with('status', 'Website settings saved.');
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'color_') => 'brand',
            str_starts_with($key, 'seo_') || str_starts_with($key, 'ga_') || str_starts_with($key, 'gsc_') => 'seo',
            str_starts_with($key, 'stat_') => 'about',
            str_starts_with($key, 'notify_') => 'email',
            in_array($key, ['email', 'phone', 'whatsapp', 'address', 'city', 'hours'], true) => 'contact',
            default => 'general',
        };
    }
}
