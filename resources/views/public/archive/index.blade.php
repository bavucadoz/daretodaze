@extends('layouts.public')

@section('title', __('nav.archive'))

@section('content')
    <div class="container">
        <header class="page-head">
            <h1 class="headline">{{ __('nav.archive') }}</h1>
            <p class="lead">{{ __('archive.intro') }}</p>
        </header>

        <div class="story-tools">
            <nav aria-label="{{ __('archive.types_label') }}">
                <ul class="category-list" role="list">
                    <li>
                        <a href="{{ route('archive.index') }}" @if (! $type) aria-current="true" @endif>
                            {{ __('stories.all') }}
                        </a>
                    </li>

                    @foreach ($types as $slug)
                        <li>
                            <a href="{{ route('archive.index', ['type' => $slug]) }}"
                               @if ($type === $slug) aria-current="true" @endif>
                                {{ __('archive.types.' . $slug) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="story-status">
            <p class="meta">{{ trans_choice('archive.count', $items->count(), ['count' => $items->count()]) }}</p>

            @if ($type)
                <a class="story-status__clear" href="{{ route('archive.index') }}">{{ __('stories.clear') }}</a>
            @endif
        </div>

        @if ($items->isNotEmpty())
            @php
                // Lebar kolom bergantian: tiga gambar pertama 5+3+4, lalu 3+4+5, lalu 4+5+3.
                $spans = ['lg-5', 'lg-3', 'lg-4', 'lg-3', 'lg-4', 'lg-5', 'lg-4', 'lg-5', 'lg-3'];
            @endphp

            <ul class="grid archive-grid" role="list">
                @foreach ($items as $item)
                    <li class="archive-item md-3 {{ $spans[$loop->index % count($spans)] }}">
                        {{-- Tanpa JavaScript, tautan ini membuka berkas gambar. Dengan JavaScript, membuka penampil. --}}
                        <a href="{{ $item->image_url }}"
                           data-lightbox
                           data-title="{{ $item->title }}"
                           data-alt="{{ $item->image_alt }}"
                           data-caption="{{ $item->caption }}"
                           data-credit="{{ $item->credit }}, {{ $item->year }}">
                            <img src="{{ $item->image_url }}" alt="{{ $item->image_alt }}"
                                 width="960" height="1280" loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}">
                        </a>

                        <p class="archive-item__title">{{ $item->title }}</p>
                        <p class="meta">{{ $item->credit }}, {{ $item->year }}</p>
                    </li>
                @endforeach
            </ul>

            <dialog class="lightbox" data-lightbox-dialog aria-label="{{ __('archive.viewer') }}">
                <div class="lightbox__panel">
                    <figure class="lightbox__figure">
                        <img data-lightbox-image src="" alt="">
                    </figure>

                    <div class="lightbox__bar">
                        <div class="lightbox__caption" aria-live="polite">
                            <p class="lightbox__title" data-lightbox-title></p>
                            <p data-lightbox-caption></p>
                            <p class="lightbox__credit" data-lightbox-credit></p>
                        </div>

                        <div class="lightbox__controls">
                            <p class="lightbox__count" data-lightbox-count></p>
                            <button class="lightbox__btn" type="button" data-lightbox-prev>{{ __('archive.previous') }}</button>
                            <button class="lightbox__btn" type="button" data-lightbox-next>{{ __('archive.next') }}</button>

                            {{-- method="dialog" menutup penampil tanpa JavaScript --}}
                            <form method="dialog">
                                <button class="lightbox__btn" type="submit">{{ __('archive.close') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </dialog>
        @else
            <div class="empty-state">
                <p class="lead">{{ __('archive.empty') }}</p>
                <x-button variant="secondary" :href="route('archive.index')">{{ __('stories.clear') }}</x-button>
            </div>
        @endif
    </div>
@endsection