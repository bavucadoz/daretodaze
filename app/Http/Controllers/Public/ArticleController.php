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

    public function show(string $slug): View
    {
        $story = SampleContent::findStory($slug);

        // Cerita yang tidak ada (di Phase 4: juga yang masih draft) menghasilkan 404.
        abort_if($story === null, 404);

        // HTML mentah di dalam Markdown dibuang, dan tautan berbahaya ditolak.
        $bodyHtml = Str::markdown($story->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('public.stories.show', [
            'story' => $story,
            'bodyHtml' => $bodyHtml,
            'readingMinutes' => max(1, (int) ceil(str_word_count(strip_tags($bodyHtml)) / 200)),
            'related' => SampleContent::relatedTo($story),
        ]);
    }
}