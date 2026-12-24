<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SampleArchive;
use App\Support\SampleContent;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stories = SampleContent::stories();

        return view('public.home', [
            'issue' => SampleContent::issue(),
            'featured' => $stories->first(),
            'latest' => $stories->slice(1)->values(),
            'archive' => SampleArchive::items()->take(3),
        ]);
    }
}