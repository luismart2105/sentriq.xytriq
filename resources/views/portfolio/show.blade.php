@extends('layouts.site')

@section('title', $work->title)
@section('description', Str::limit($work->description, 155))

@section('content')
    <section class="page-hero page-hero--compact">
        <div class="container page-hero__inner">
            <a class="eyebrow" href="{{ route('portfolio.index', ['categoria' => $work->category->id]) }}">{{ $work->category->name }}</a>
            <h1>{{ $work->title }}</h1>
            <p class="portfolio-description">{{ $work->description }}</p>
        </div>
    </section>

    <section class="section section--light" aria-label="Fotos y videos del trabajo">
        <div class="container">
            <div class="portfolio-gallery">
                @foreach ($work->media as $item)
                    @php($label = $work->title.' · '.($item->isVideo() ? 'video' : 'foto').' '.$loop->iteration)
                    @php($url = route('portfolio.media', $item))
                    @if ($item->isVideo())
                        <x-portfolio-media :item="$item" :url="$url" :label="$label" />
                    @else
                        <a href="{{ $url }}">
                            <x-portfolio-media :item="$item" :url="$url" :label="$label" />
                        </a>
                    @endif
                @endforeach
            </div>
            <a class="button button--outline" href="{{ route('portfolio.index') }}">Volver al portafolio</a>
        </div>
    </section>
@endsection
