<?php

namespace App\Http\Controllers;

use App\Actions\StoreCategoriesAction;
use App\Actions\StorePlaylistsAction;
use App\Http\Requests\FetchPlaylistsRequest;
use App\Models\Category;
use App\Models\Playlist;
use App\Services\AiQueryGeneratorService;
use App\Services\YouTubeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategoryNames = $request->input('categories', []);
        $filter = $request->input('filter', 'all');

        $selectedCategories = collect();
        $playlists = null;

        if (! empty($selectedCategoryNames)) {
            if (! empty($selectedCategoryNames)) {
                $selectedCategories = Category::query()
                    ->selectedByNames($selectedCategoryNames)
                    ->withSelectedPlaylistsCount($selectedCategoryNames)
                    
                    ->get();

                $playlists = Playlist::query()
                    ->withCategories()
                    ->inSelectedCategories($selectedCategoryNames)
                    ->filterByCategory($filter)
                    ->latest()
                    ->paginate(12)
                    ->withQueryString();
            }
        }
        
        return view('playlists.index', [
            'playlists' => $playlists,
            'selectedCategories' => $selectedCategories,
            'activeFilter' => $filter,
        ]);
    }

    public function fetch(
        FetchPlaylistsRequest $request,
        StoreCategoriesAction $storeCategoriesAction,
        AiQueryGeneratorService $aiQueryGeneratorService,
        StorePlaylistsAction $storePlaylistsAction,
        YouTubeService $youTubePlaylistService
    ): RedirectResponse {
        $categoryNames = $request->getCategories();

        $categories = $storeCategoriesAction->handle($categoryNames);

        foreach ($categories as $category) {
            $queries = $aiQueryGeneratorService->generateQueries($category->name, rand(10, 20));

            foreach ($queries as $query) {
                $playlists = $youTubePlaylistService->searchPlaylists($query, 2);

                $storePlaylistsAction->handle($category, $playlists);
            }
        }

        if(! empty($playlists)) {
            session()->flash('success', 'تم جمع الدورات بنجاح!');
        }

        return redirect()->route('playlists.index', [
            'categories' => $categories->pluck('name')->all(),
        ]);
    }
}
