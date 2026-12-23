@extends('layouts.public')

@section('title', __('errors.not_found_title'))

@section('content')
    <div class="container">
        <section class="error-page">
            <p class="meta">404</p>
            <h1 class="headline">{{ __('errors.not_found_title') }}</h1>
            <p class="lead">{{ __('errors.not_found_text') }}</p>

            <div class="button-row">
                <x-button :href="route('home')">{{ __('errors.back_home') }}</x-button>
                <x-button variant="secondary" :href="route('stories.index')">{{ __('home.all_stories') }}</x-button>
            </div>
        </section>
    </div>
@endsection