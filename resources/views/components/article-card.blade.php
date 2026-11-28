@props([
    'href',
    'title',
    'image' => null,
    'alt' => '',
    'category' => null,
    'excerpt' => null,
    'author' => null,
    'date' => null,
])

<article {{ $attributes->class(['article-card']) }}>
    <a class="article-card__link" href="{{ $href }}">
        @if ($image)
            <img class="article-card__image" src="{{ $image }}" alt="{{ $alt }}" width="960" height="1280" loading="lazy">
        @endif

        @if ($category)
            <p class="meta">{{ $category }}</p>
        @endif

        <h3 class="article-card__title">{{ $title }}</h3>
    </a>

    @if ($excerpt)
        <p class="article-card__excerpt">{{ $excerpt }}</p>
    @endif

    @if ($author || $date)
        <p class="meta">{{ collect([$author, $date])->filter()->implode(', ') }}</p>
    @endif
</article>