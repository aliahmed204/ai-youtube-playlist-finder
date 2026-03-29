<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{

    protected $fillable = [
        'name',
        'slug',
    ];

    protected $slugSource = 'name';

    //  ------------- Scopes -------------

    public function scopeSelectedByNames(Builder $query, array $categoryNames): Builder
    {
        return $query->whereIn('name', $categoryNames);
    }

    public function scopeWithSelectedPlaylistsCount(Builder $query, array $categoryNames): Builder
    {
        return $query->withCount([
            'playlists' => function (Builder $q) use ($categoryNames) {
                $q->whereHas('categories', function (Builder $subQuery) use ($categoryNames) {
                    $subQuery->whereIn('name', $categoryNames);
                });
            }
        ]);
    }

    //  ------------- Relationships ---------

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
            ->withTimestamps();
    }
}
