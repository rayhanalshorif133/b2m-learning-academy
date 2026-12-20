<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

class YouTube
{
    /**
     * Video ID from any common YouTube link (watch?v=, youtu.be/, shorts/, embed/, live/)
     * or a bare 11-character ID. Null if it isn't a YouTube video.
     */
    public static function videoId(?string $input): ?string
    {
        $input = trim((string) $input);

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $input)) {
            return $input;
        }

        $pattern = '~^(?:https?://)?(?:www\.|m\.|music\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';

        return preg_match($pattern, $input, $m) ? $m[1] : null;
    }

    /** Playlist ID from a playlist link (…?list=PL…) or a bare ID. */
    public static function playlistId(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }
        if (preg_match('/[?&]list=([A-Za-z0-9_-]+)/', $input, $m)) {
            return $m[1];
        }

        return preg_match('/^[A-Za-z0-9_-]{10,64}$/', $input) ? $input : null;
    }

    /** Video title from YouTube's public oEmbed endpoint (no API key). Null on failure. */
    public static function title(string $videoId): ?string
    {
        try {
            $response = Http::timeout(6)->get('https://www.youtube.com/oembed', [
                'url' => 'https://www.youtube.com/watch?v='.$videoId,
                'format' => 'json',
            ]);

            return $response->successful() ? ($response->json('title') ?: null) : null;
        } catch (Throwable) {
            return null;
        }
    }

    public static function watchUrl(string $videoId): string
    {
        return 'https://www.youtube.com/watch?v='.$videoId;
    }

    public static function thumbnail(string $videoId): string
    {
        return 'https://i.ytimg.com/vi/'.$videoId.'/mqdefault.jpg';
    }
}
