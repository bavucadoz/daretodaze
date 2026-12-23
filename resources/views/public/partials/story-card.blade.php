@php
    $date = $story->published_at->locale(app()->getLocale())->translatedFormat('j F Y');
@endphp

<x-article-card
    :class="$class ?? ''"
    :href="route('stories.show', $story->slug)"
    :image="$story->cover_url"
    :alt="$story->cover_alt"
    :category="$story->category->name"
    :title="$story->title"
    :excerpt="$story->excerpt"
    :author="$story->contributor->name"
    :date="$date"
/>