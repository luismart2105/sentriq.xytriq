@props(['item', 'url', 'label'])

@if ($item->isVideo())
    <video controls playsinline preload="metadata" aria-label="{{ $label }}">
        <source src="{{ $url }}" type="{{ $item->mime_type }}">
        <a href="{{ $url }}">Abrir video</a>
    </video>
@else
    <img src="{{ $url }}" alt="{{ $label }}" loading="lazy" decoding="async">
@endif
