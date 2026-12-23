<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class Site
{
    private ?array $settings = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        if (array_key_exists($key, $settings) && $settings[$key] !== null && $settings[$key] !== '') {
            return $settings[$key];
        }

        return $default ?? ($settings[$key] ?? null);
    }

    public function all(): array
    {
        if ($this->settings !== null) {
            return $this->settings;
        }

        try {
            $stored = Cache::remember('site.settings', 3600, function () {
                return Setting::query()->pluck('value', 'key')->all();
            });
        } catch (Throwable) {
            $stored = [];
        }

        return $this->settings = array_merge(SiteDefaults::all(), $stored);
    }

    public function bool(string $key): bool
    {
        return filter_var($this->get($key), FILTER_VALIDATE_BOOLEAN);
    }

    public function color(string $key, string $fallback): string
    {
        $value = (string) $this->get($key, $fallback);

        return preg_match('/^#[0-9A-Fa-f]{6}$/', $value) ? $value : $fallback;
    }

    public function asset(?string $path): string
    {
        if (! $path) {
            return asset('brand/placeholder.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (is_file(public_path($path))) {
            return asset($path);
        }

        return CloudMediaUrl::url(config('studio.media_disk', 'public'), $path);
    }

    public function logo(string $variant = 'light'): string
    {
        $key = $variant === 'dark' ? 'logo_dark' : 'logo_light';

        return $this->asset((string) $this->get($key));
    }

    public function favicon(): string
    {
        return $this->asset((string) $this->get('favicon'));
    }

    public function name(): string
    {
        return (string) $this->get('site_name');
    }

    public function phoneHref(): ?string
    {
        $phone = preg_replace('/[^\d+]/', '', (string) $this->get('phone'));

        return $phone ? 'tel:'.$phone : null;
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) $this->get('whatsapp'));

        if (! $number) {
            return null;
        }

        $url = 'https://wa.me/'.$number;

        if ($message) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public function mapEmbedUrl(): ?string
    {
        $url = trim((string) $this->get('maps_embed_url'));

        if (preg_match('#^https://(www\.)?google\.[a-z.]+/maps/embed\?#i', $url)) {
            return $url;
        }

        return null;
    }

    public function analyticsId(): ?string
    {
        $id = strtoupper(trim((string) $this->get('ga_measurement_id')));

        return preg_match('/^(G|GTM|AW)-[A-Z0-9-]+$/', $id) ? $id : null;
    }

    public function searchConsoleToken(): ?string
    {
        $token = trim((string) $this->get('gsc_verification'));

        return preg_match('/^[A-Za-z0-9_-]{10,120}$/', $token) ? $token : null;
    }

    public function statistics(): array
    {
        $stats = [];

        foreach ([1, 2, 3] as $index) {
            $label = trim((string) $this->get('stat_'.$index.'_label'));
            $value = trim((string) $this->get('stat_'.$index.'_value'));

            if ($label !== '' && $value !== '') {
                $stats[] = ['label' => $label, 'value' => $value];
            }
        }

        return $stats;
    }

    public function usesPlaceholderContact(): bool
    {
        return str_contains((string) $this->get('phone'), '00000')
            || str_ends_with(strtolower((string) $this->get('email')), '.example');
    }

    public function secret(string $key): ?string
    {
        $value = (string) $this->get($key, '');

        if ($value === '') {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (Throwable) {
            return $value;
        }
    }

    public function navigation(): Collection
    {
        try {
            $ids = Cache::remember('site.navigation.ids', 600, function () {
                return Category::query()
                    ->active()
                    ->roots()
                    ->where('show_in_nav', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->pluck('id')
                    ->all();
            });

            if ($ids === []) {
                return collect();
            }

            return Category::query()
                ->whereIn('id', $ids)
                ->with(['children' => function ($query) {
                    $query->active()->where('show_in_nav', true)->orderBy('sort_order')->with(['children' => function ($nested) {
                        $nested->active()->where('show_in_nav', true)->orderBy('sort_order');
                    }]);
                }])
                ->get()
                ->sortBy(fn (Category $category) => array_search($category->id, $ids, true))
                ->values();
        } catch (Throwable) {
            return collect();
        }
    }

    public function socialLinks(): Collection
    {
        try {
            return Cache::remember('site.social', 600, function () {
                return SocialLink::query()
                    ->where('is_active', true)
                    ->whereNotNull('url')
                    ->where('url', '!=', '')
                    ->orderBy('sort_order')
                    ->get();
            });
        } catch (Throwable) {
            return collect();
        }
    }

    public function flush(): void
    {
        $this->settings = null;

        try {
            Cache::forget('site.settings');
            Cache::forget('site.navigation');
            Cache::forget('site.navigation.ids');
            Cache::forget('site.social');
            Cache::forget('site.instagram');
        } catch (Throwable) {
            // Cache is optional during early setup.
        }
    }
}
