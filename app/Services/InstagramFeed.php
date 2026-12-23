<?php

namespace App\Services;

use App\Support\Site;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class InstagramFeed
{
    public function __construct(private Site $site) {}

    public function posts(): array
    {
        $token = $this->site->secret('instagram_token');

        if (! $token) {
            return [];
        }

        try {
            return Cache::remember('site.instagram', 1800, function () use ($token) {
                $response = Http::timeout(4)->acceptJson()->get('https://graph.instagram.com/me/media', [
                    'fields' => 'id,caption,media_url,permalink,thumbnail_url,media_type',
                    'access_token' => $token,
                    'limit' => 8,
                ]);

                if (! $response->ok()) {
                    return [];
                }

                return array_values(array_filter(
                    $response->json('data') ?? [],
                    fn ($post) => ! empty($post['media_url']) || ! empty($post['thumbnail_url']),
                ));
            });
        } catch (Throwable) {
            return [];
        }
    }
}
