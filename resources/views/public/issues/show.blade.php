@extends('layouts.public')

@section('title', $issue->title . ', ' . __('issue.label', ['number' => $issue->issue_number]))
@section('description', $issue->description)

@section('content')
    <x-issue-cover
        tag="h1"
        :number="$issue->issue_number"
        :title="$issue->title"
        :theme="$issue->theme"
        :date="$issue->published_at"
        :image="$issue->cover_url"
        :alt="$issue->cover_alt"
        :credit="$issue->cover_credit"
        :background="$issue->background"
        :text="$issue->text"
        :accent="$issue->accent"
    >
        <p>{{ $issue->description }}</p>
    </x-issue-cover>

    <section class="section" aria-labelledby="contents-title">
        <div class="container">
            <h2 class="title" id="contents-title">{{ __('issues.contents') }}</h2>

            @if ($stories->isNotEmpty())
                <ol class="contents" role="list">
                    @foreach ($stories as $story)
                        <li class="contents__item">
                            <h3 class="contents__title">
                                <a href="{{ route('stories.show', $story->slug) }}">{{ $story->title }}</a>
                            </h3>

                            <p class="meta contents__who">{{ $story->category->name }}, {{ $story->contributor->name }}</p>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="empty-state">{{ __('issues.empty') }}</p>
            @endif
        </div>
    </section>

    @if ($others->isNotEmpty())
        <section class="section" aria-labelledby="more-title">
            <div class="container">
                <div class="section-head">
                    <h2 class="title" id="more-title">{{ __('issues.more') }}</h2>
                    <x-button variant="secondary" :href="route('issues.index')">{{ __('nav.issues') }}</x-button>
                </div>

                <ul class="grid issue-thumbs" role="list">
                    @foreach ($others as $other)
                        <li class="md-2 lg-3">
                            <a href="{{ route('issues.show', $other->slug) }}">
                                <img src="{{ $other->cover_url }}" alt="{{ $other->cover_alt }}"
                                     width="960" height="1280" loading="lazy">
                                <p class="meta">
                                    {{ __('issue.label', ['number' => $other->issue_number]) }}, {{ $other->title }}
                                </p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection