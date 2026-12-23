@extends('layouts.public')

@section('title', __('nav.issues'))

@section('content')
    <div class="container">
        <header class="page-head">
            <h1 class="headline">{{ __('nav.issues') }}</h1>
            <p class="lead">{{ __('issues.intro') }}</p>
        </header>
    </div>

    @forelse ($issues as $issue)
        <section class="issue-band {{ $loop->even ? 'issue-band--flip' : '' }}"
                 style="{{ $issue->theme_style }}"
                 aria-labelledby="issue-{{ $issue->slug }}">
            <div class="container">
                <div class="grid issue-band__grid">
                    <div class="issue-band__cover md-3 lg-4">
                        <img src="{{ $issue->cover_url }}" alt="{{ $issue->cover_alt }}"
                             width="960" height="1280" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                    </div>

                    <div class="issue-band__text md-3 lg-6 lg-start-6">
                        <p class="issue-band__meta">
                            {{ __('issue.label', ['number' => $issue->issue_number]) }},
                            {{ $issue->published_at->locale(app()->getLocale())->translatedFormat('F Y') }},
                            {{ trans_choice('issues.stories_count', $issue->stories_count, ['count' => $issue->stories_count]) }}
                        </p>

                        <h2 class="headline" id="issue-{{ $issue->slug }}">
                            <a class="issue-band__link" href="{{ route('issues.show', $issue->slug) }}">{{ $issue->title }}</a>
                        </h2>

                        <p class="lead">{{ $issue->theme }}</p>
                    </div>
                </div>
            </div>
        </section>
    @empty
        <div class="container">
            <p class="empty-state">{{ __('issues.empty_index') }}</p>
        </div>
    @endforelse
@endsection