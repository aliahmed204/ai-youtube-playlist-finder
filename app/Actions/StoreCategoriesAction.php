<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class StoreCategoriesAction
{
    public function handle(array $categories): Collection
    {
        return collect($categories)
            ->map(function (string $name) {
                return Category::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                );
            });
    }
}