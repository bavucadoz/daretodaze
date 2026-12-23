@extends('layouts.public')

@section('title', __('nav.stories'))

@section('content')
    <div class="container">
        <header class="page-head">
            <h1 class="headline">{{ __('nav.stories') }}</h1>
            <p class="lead">{{ __('stories.intro') }}</p>
        </header>

        <div class="story-tools">
            <nav aria-label="{{ __('stories.categories') }}">
                <ul class="category-list" role="list">
                    <li>
                        <a href="{{ route('stories.index', array_filter(['q' => $search])) }}"
                           @if (! $category) aria-current="true" @endif>
                            {{ __('stories.all') }}
                        </a>
                    </li>

                    @foreach ($categories as $item)
                        <li>
                            <a href="{{ route('stories.index', array_filter(['category' => $item->slug, 'q' => $search])) }}"
                               @if ($category && $category->slug === $item->slug) aria-current="true" @endif>
                                {{ $item->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form class="search" method="GET" action="{{ route('stories.index') }}" role="search">
                <label class="sr-only" for="q">{{ __('stories.search_label') }}</label>
                <input id="q" type="search" name="q" value="{{ $search }}" maxlength="100"
                       placeholder="{{ __('stories.search_placeholder') }}">

                @if ($category)
                    <input type="hidden" name="category" value="{{ $category->slug }}">
                @endif

                <x-button type="submit">{{ __('stories.search') }}</x-button>
            </form>
        </div>

        <div class="story-status">
            <p class="meta">{{ trans_choice('stories.count', $stories->total(), ['count' => $stories->total()]) }}</p>

            @if ($filtered)
                <a class="story-status__clear" href="{{ route('stories.index') }}">{{ __('stories.clear') }}</a>
            @endif
        </div>

        @if ($stories->isNotEmpty())
            <div class="grid story-grid">
                @foreach ($stories as $story)
                    @include('public.partials.story-card', ['story' => $story, 'class' => 'md-3 lg-4'])
                @endforeach
            </div>

            {{ $stories->links('pagination.editorial') }}
        @else
            <div class="empty-state">
                <h2 class="title">{{ __('stories.empty_title') }}</h2>
                <p>{{ __('stories.empty_hint') }}</p>
                <x-button variant="secondary" :href="route('stories.index')">{{ __('stories.clear') }}</x-button>
            </div>
        @endif
    </div>
@endsection