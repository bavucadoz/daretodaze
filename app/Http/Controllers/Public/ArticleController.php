<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SampleContent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $categories = SampleContent::categories();

        // Hanya nilai string yang dikenali yang dipakai. Sisanya diabaikan.
        $slug = $request->query('category');
        $category = is_string($slug) ? $categories->firstWhere('slug', $slug) : null;

        $term = $request->query('q');
        $search = is_string($term) ? Str::limit(trim($term), 100, '') : '';

        $stories = SampleContent::paginateStories($category?->slug, $search !== '' ? $search : null, perPage: 9)
            ->withQueryString();

        return view('public.stories.index', [
            'stories' => $stories,
            'categories' => $categories,
            'category' => $category,
            'search' => $search,
            'filtered' => $category !== null || $search !== '',
        ]);
    }
}