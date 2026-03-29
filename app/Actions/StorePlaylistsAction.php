<?php

namespace App\Actions;

use App\Models\Category;
use App\Models\Playlist;
use Illuminate\Support\Collection;

class StorePlaylistsAction
{
    public function handle(Category $category, array $playlists): Collection
    {
        return collect($playlists)
            ->map(function (array $playlistData) use ($category) {
                $playlist = Playlist::updateOrCreate(
                    [
                        'playlist_id' => $playlistData['playlist_id'],
                    ],
                    [
                        'title' => $playlistData['title'],
                        'description' => $playlistData['description'] ?? null,
                        'thumbnail' => $playlistData['thumbnail'] ?? null,
                        'channel_name' => $playlistData['channel_name'],
                    ]
                );

                $category->playlists()->syncWithoutDetaching([$playlist->id]);

                return $playlist;
            })
            ->unique('id')
            ->values();
    }
}