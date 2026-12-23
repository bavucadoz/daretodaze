<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SampleContent;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(): View
    {
        $issues = SampleContent::issues()->map(function (object $issue) {
            $issue->stories_count = SampleContent::storiesOfIssue($issue)->count();

            return $issue;
        });

        return view('public.issues.index', ['issues' => $issues]);
    }

    public function show(string $slug): View
    {
        $issue = SampleContent::findIssue($slug);

        // Edisi yang tidak ada (di Phase 4: juga yang masih draft) menghasilkan 404.
        abort_if($issue === null, 404);

        return view('public.issues.show', [
            'issue' => $issue,
            'stories' => SampleContent::storiesOfIssue($issue),
            'others' => SampleContent::issues()
                ->reject(fn (object $other) => $other->slug === $issue->slug)
                ->values(),
        ]);
    }
}