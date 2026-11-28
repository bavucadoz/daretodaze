@extends('layouts.public')

@section('title', __('home.title'))

@section('content')
    <h1 class="sr-only">{{ config('app.name') }}. Dare to be seen. Dare to be different.</h1>

    {{-- 1. Hero berwarna edisi: sampul menjorok keluar ke bagian berikutnya --}}
    <section class="home-hero" style="{{ $issue->theme_style }}" aria-labelledby="hero-title">
        <div class="container">
            <div class="grid home-hero__grid">
                <div class="home-hero__story lg-6">
                    <h2 class="headline" id="hero-title">
                        <a href="{{ url('/stories/' . $featured->slug) }}">{{ $featured->title }}</a>
                    </h2>

                    <p class="lead">{{ $featured->excerpt }}</p>

                    <x-button variant="inverse" :href="url('/stories/' . $featured->slug)">
                        {{ __('home.read_story') }}
                    </x-button>

                    <p class="home-hero__issue">
                        <a href="{{ url('/issues/' . $issue->slug) }}">
                            {{ __('issue.label', ['number' => $issue->issue_number]) }}, {{ $issue->title }}
                        </a>
                    </p>
                </div>

                <div class="home-hero__cover md-3 lg-4 lg-start-9">
                    <a href="{{ url('/issues/' . $issue->slug) }}">
                        <img src="{{ $issue->cover_url }}" alt="{{ $issue->cover_alt }}"
                             width="960" height="1280" fetchpriority="high">
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Terbaru: dua kartu bergambar, lalu daftar tipografis --}}
    <section class="section" aria-labelledby="latest-title">
        <div class="container">
            <div class="section-head">
                <h2 class="title" id="latest-title">{{ __('home.latest') }}</h2>
                <x-button variant="secondary" :href="url('/stories')">{{ __('home.all_stories') }}</x-button>
            </div>

            <div class="grid">
                @foreach ($latest->take(2) as $story)
                    @include('public.partials.story-card', [
                        'story' => $story,
                        'class' => $loop->first ? 'md-4 lg-7' : 'md-2 lg-4 lg-start-9 home-offset',
                    ])
                @endforeach
            </div>

            <ul class="story-index" role="list">
                @foreach ($latest->slice(2) as $story)
                    <li class="story-index__item">
                        <p class="meta">{{ $story->category->name }}</p>

                        <h3 class="story-index__title">
                            <a href="{{ url('/stories/' . $story->slug) }}">{{ $story->title }}</a>
                        </h3>

                        <p class="meta story-index__who">
                            {{ $story->contributor->name }}, {{ $story->published_at->locale(app()->getLocale())->translatedFormat('j F Y') }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 3. Pratinjau arsip visual: gambar lebar dengan tinggi tidak sama --}}
    <section class="section" aria-labelledby="archive-title">
        <div class="container">
            <div class="section-head">
                <h2 class="title" id="archive-title">{{ __('home.archive') }}</h2>
                <x-button variant="secondary" :href="url('/archive')">{{ __('home.open_archive') }}</x-button>
            </div>

            <ul class="grid archive-preview" role="list">
                @foreach ($archive as $item)
                    <li class="archive-preview__item {{ ['md-3 lg-5', 'md-3 lg-4', 'md-2 lg-3'][$loop->index] }}">
                        <a href="{{ url('/archive') }}">
                            {{-- SEMENTARA: style hanya untuk memotong foto contoh. Dibuang di Phase 4. --}}
                            <img src="{{ $item->image_url }}" alt="{{ $item->image_alt }}" loading="lazy"
                                 width="960" height="1280"
                                 style="aspect-ratio: {{ $item->ratio }}; object-position: {{ $item->focus }};">
                            <p class="meta">{{ $item->title }}, {{ $item->credit }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection