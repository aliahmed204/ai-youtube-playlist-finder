<?php 

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class YouTubeService
{

    private string $apiUrl = 'https://www.googleapis.com/youtube/v3/search';

    public function searchPlaylists(string $query, int $maxResults = 2): array
    {
        try {
            $response = Http::timeout(30)
                ->get($this->apiUrl, [
                    'part' => 'snippet',
                    'q' => $query,
                    'type' => 'playlist',
                    'maxResults' => $maxResults,
                    'key' => config('services.youtube.api_key'),
                ]);

            if ($response->failed()) {
                return [];
            }

            $items = data_get($response->json(), 'items', []);

            if (! is_array($items)) {
                return [];
            }

            return collect($items)
                ->map(fn (array $item) => $this->mapPlaylistItem($item))
                ->filter()
                ->unique('playlist_id')
                ->values()
                ->all();
        } catch (Throwable $e) {
            return [];
        }
    }

    private function mapPlaylistItem(array $item): ?array
    {
        $playlistId = data_get($item, 'id.playlistId');

        if (blank($playlistId)) {
            return null;
        }

        return [
            'playlist_id'  => $playlistId,
            'title'        => trim((string) data_get($item, 'snippet.title', '')),
            'description'  => $this->normalizeNullableString(data_get($item, 'snippet.description')),
            'thumbnail'    => $this->extractThumbnail($item),
            'channel_name' => trim((string) data_get($item, 'snippet.channelTitle', '')),
        ];
    }

    private function extractThumbnail(array $item): ?string
    {
        return data_get($item, 'snippet.thumbnails.high.url')
            ?? data_get($item, 'snippet.thumbnails.medium.url')
            ?? data_get($item, 'snippet.thumbnails.default.url');
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/\s+/', ' ', $value));

        return $value === '' ? null : $value;
    }
}