@props(['tag'])

@php
$bgClass = \App\Models\Tag::COLORS[$tag->color] ?? 'bg-secondary text-foreground';
@endphp

<div class="text-xs px-1 py-0.5 rounded {{ $bgClass }}">
    <p>{{ $tag->name }}</p>
</div>