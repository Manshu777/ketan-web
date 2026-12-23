<?php

namespace App\Services;

class VideoUrlParser
{
    /**
     * @return array{provider: string, id: string, url: string}|null
     */
    public function parse(?string $url): ?array
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $url, $matches)) {
            return [
                'provider' => 'youtube',
                'id' => $matches[1],
                'url' => $url,
            ];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d{5,})~', $url, $matches)) {
            return [
                'provider' => 'vimeo',
                'id' => $matches[1],
                'url' => $url,
            ];
        }

        return null;
    }
}
