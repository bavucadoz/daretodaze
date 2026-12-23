@props([
    'number',
    'title',
    'image',
    'alt',
    'credit' => null,
    'theme' => null,
    'date' => null,
    'href' => null,
    'background' => null,
    'text' => null,
    'accent' => null,
    'tag' => 'h2',
])

@php
    // Warna hanya diterima kalau ketiganya hex valid. Selain itu dipakai warna bawaan CSS.
    $isHex = fn ($value) => is_string($value)
        && preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $value) === 1;
    $themed = $isHex($background) && $isHex($text) && $isHex($accent);

    $monthYear = $date
        ? \Illuminate\Support\Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('F Y')
        : null;
@endphp

<section {{ $attributes->class(['issue-cover']) }}
    @if ($themed) style="--issue-bg: {{ $background }}; --issue-text: {{ $text }}; --issue-accent: {{ $accent }};" @endif>
    <div class="container">
        <div class="grid issue-cover__grid">
            <div class="issue-cover__image lg-5">
                <img src="{{ $image }}" alt="{{ $alt }}" width="960" height="1280" fetchpriority="high">

                @if ($credit)
                    <p class="issue-cover__credit">{{ $credit }}</p>
                @endif
            </div>

            <div class="issue-cover__text lg-6 lg-start-7">
                <p class="issue-cover__number">{{ __('issue.label', ['number' => $number]) }}</p>

                <{{ $tag }} class="headline">{{ $title }}</{{ $tag }}>

                @if ($theme)
                    <p class="lead">{{ $theme }}</p>
                @endif

                @if ($monthYear)
                    <p class="issue-cover__date">{{ $monthYear }}</p>
                @endif

                @if (! $slot->isEmpty())
                    <div class="issue-cover__body">{{ $slot }}</div>
                @endif

                @if ($href)
                    <x-button :href="$href" variant="inverse">{{ __('issue.view') }}</x-button>
                @endif
            </div>
        </div>
    </div>
</section>