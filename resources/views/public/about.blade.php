@extends('layouts.public')

@section('title', __('nav.about'))
@section('description', __('about.lead'))

@section('content')
    <div class="container">
        <header class="page-head">
            <h1 class="headline">Dare to be seen. Dare to be different.</h1>
            <p class="lead">{{ __('about.lead') }}</p>
        </header>

        <dl class="about-list">
            @foreach (['publish', 'credit', 'permission'] as $key)
                <div class="about-list__row grid">
                    <dt class="lg-3">{{ __('about.' . $key . '.title') }}</dt>
                    <dd class="lg-7 lg-start-5">{{ __('about.' . $key . '.text') }}</dd>
                </div>
            @endforeach

            @if ($instagram || $email)
                <div class="about-list__row grid">
                    <dt class="lg-3">{{ __('about.contact') }}</dt>
                    <dd class="lg-7 lg-start-5">
                        @if ($instagram)
                            <a href="{{ $instagram }}" rel="noopener">{{ __('about.instagram') }}</a>
                        @endif

                        @if ($instagram && $email)
                            <br>
                        @endif

                        @if ($email)
                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                        @endif
                    </dd>
                </div>
            @endif
        </dl>
    </div>
@endsection