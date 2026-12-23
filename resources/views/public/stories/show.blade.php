@extends('layouts.public')

@section('title', $story->title)
@section('description', $story->excerpt)

@section('content')
    <article>
        <header class="story-head">
            <div class="container">
                <div class="grid story-head__grid">
                    <div class="story-head__text lg-7">
                        <p class="meta">
                            <a href="{{ route('stories.index', ['category' => $story->category->slug]) }}">{{ $story->category->name }}</a>
                        </p>

                        <h1 class="headline">{{ $story->title }}</h1>

                        <p class="lead">{{ $story->excerpt }}</p>
                    </div>

                    @if ($story->cover_url)
                        <figure class="story-head__figure md-3 lg-4 lg-start-9">
                            <img src="{{ $story->cover_url }}" alt="{{ $story->cover_alt }}"
                                 width="960" height="1280" fetchpriority="high">
                            <figcaption class="meta">{{ $story->cover_credit }}</figcaption>
                        </figure>
                    @endif
                </div>
            </div>
        </header>

        <div class="container">
            <div class="grid story-body">
                <aside class="story-meta lg-3" aria-label="{{ __('story.about') }}">
                    <p class="story-meta__author">{{ $story->contributor->name }}</p>
                    <p class="meta">
                        <time datetime="{{ $story->published_at->toDateString() }}">
                            {{ $story->published_at->locale(app()->getLocale())->translatedFormat('j F Y') }}
                        </time>
                    </p>
                    <p class="meta">{{ __('story.reading_time', ['minutes' => $readingMinutes]) }}</p>
                </aside>

                {{-- Satu-satunya keluaran tanpa escape: Markdown yang HTML-nya sudah dibuang di controller. --}}
                <div class="prose lg-7 lg-start-5">
                    {!! $bodyHtml !!}
                </div>
            </div>
        </div>
    </article>

    {{-- Cerita boleh terbit tanpa edisi. Warna edisi hanya berlaku di dalam blok ini. --}}
    @if ($story->issue)
        <section class="story-issue" style="{{ $story->issue->theme_style }}">
            <div class="container story-issue__inner">
                <p>
                    {{ __('story.from_issue') }}
                    <a href="{{ route('issues.show', $story->issue->slug) }}">
                        {{ __('issue.label', ['number' => $story->issue->issue_number]) }}, {{ $story->issue->title }}
                    </a>
                </p>

                <x-button variant="inverse" :href="route('issues.show', $story->issue->slug)">{{ __('issue.view') }}</x-button>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="section" aria-labelledby="related-title">
            <div class="container">
                <div class="section-head">
                    <h2 class="title" id="related-title">{{ __('story.related') }}</h2>
                    <x-button variant="secondary" :href="route('stories.index')">{{ __('home.all_stories') }}</x-button>
                </div>

                <div class="grid">
                    @foreach ($related as $item)
                        @include('public.partials.story-card', ['story' => $item, 'class' => 'md-2 lg-4'])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection