<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SampleArchive;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    public function index(Request $request): View
    {
        $types = SampleArchive::types();

        // Hanya jenis yang dikenal yang diterima. Nilai lain diabaikan.
        $requested = $request->query('type');
        $type = is_string($requested) && in_array($requested, $types, true) ? $requested : null;

        return view('public.archive.index', [
            'items' => SampleArchive::items($type),
            'types' => $types,
            'type' => $type,
        ]);
    }
}