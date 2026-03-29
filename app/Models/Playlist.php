<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    protected $fillable = [
        'playlist_id',
        'title',
        'description',
        'thumbnail',
        'channel_name',
    ];

    //  ------------- Scopes -------------

    public function scopeWithCategories(Builder $query): Builder
    {
        return $query->with('categories:id,name');
    }

    public function scopeInSelectedCategories(Builder $query, array $categoryNames): Builder
    {
        return $query->whereHas('categories', function (Builder $q) use ($categoryNames) {
            $q->whereIn('name', $categoryNames);
        });
    }


    public function scopeFilterByCategory(Builder $query, ?string $filter): Builder
    {
        return $query->when($filter && $filter !== 'all', function (Builder $q) use ($filter) {
            $q->whereHas('categories', function (Builder $subQuery) use ($filter) {
                $subQuery->where('name', $filter);
            });
        });
    }

    //  ------------- Relationships ---------

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps();
    }
}
