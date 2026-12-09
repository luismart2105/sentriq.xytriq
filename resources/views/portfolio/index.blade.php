@extends('layouts.site')

@section('title', $category ? $category->name.' | Portafolio' : 'Portafolio')
@section('description', 'Conoce las instalaciones de seguridad electrónica realizadas por Sentriq.')

@section('content')
    <section class="page-hero page-hero--compact">
        <div class="container page-hero__inner">
            <h1>Portafolio</h1>
            <p>Explora las instalaciones realizadas por Sentriq.</p>
        </div>
    </section>

    <section class="section section--light">
        <div class="container">
            @if ($categories->isNotEmpty())
                <nav class="portfolio-filters" aria-label="Filtrar trabajos por categoría">
                    <a class="button button--small button--outline" href="{{ route('portfolio.index') }}" @if (! $category) aria-current="true" @endif>Todos</a>
                    @foreach ($categories as $option)
                        @php($selected = $category?->is($option))
                        <a class="button button--small button--outline" href="{{ route('portfolio.index', ['categoria' => $option->id]) }}" @if ($selected) aria-current="true" @endif>{{ $option->name }}</a>
                    @endforeach
                </nav>
            @endif

            @if ($works->isEmpty())
                <p>{{ $category ? 'Todavía no hay trabajos publicados en esta categoría.' : 'Todavía no hay trabajos publicados.' }}</p>
            @else
                <div class="portfolio-grid">
                    @foreach ($works as $work)
                        <article class="portfolio-card">
                            <a href="{{ route('portfolio.show', $work) }}">
                                @if ($work->cover)
                                    <img class="portfolio-card__cover" src="{{ route('portfolio.media', $work->cover) }}" alt="" loading="lazy" decoding="async">
                                @else
                                    <div class="portfolio-card__placeholder"><x-icon name="camera" /></div>
                                @endif
                                <div class="portfolio-card__body">
                                    <span class="eyebrow">{{ $work->category->name }}</span>
                                    <h2>{{ $work->title }}</h2>
                                    <p>{{ Str::limit($work->description, 155) }}</p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>

                @if ($works->hasPages())
                    <nav class="portfolio-pagination" aria-label="Páginas del portafolio">
                        @if ($works->previousPageUrl())
                            <a class="button button--small button--outline" rel="prev" href="{{ $works->previousPageUrl() }}">Anterior</a>
                        @endif
                        @if ($works->nextPageUrl())
                            <a class="button button--small button--outline" rel="next" href="{{ $works->nextPageUrl() }}">Siguiente</a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
