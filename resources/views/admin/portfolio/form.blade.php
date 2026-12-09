@extends('admin.layout')

@section('title', $work->exists ? 'Editar trabajo' : 'Nuevo trabajo')

@section('content')
    <div class="admin-heading">
        <h1>{{ $work->exists ? 'Editar trabajo' : 'Nuevo trabajo' }}</h1>
        <div class="heading-actions">
            @if ($work->is_published)
                <a class="admin-button admin-button--secondary" href="{{ route('portfolio.show', $work) }}">Ver publicación</a>
            @endif
            <a class="admin-button admin-button--secondary" href="{{ route('admin.portfolio.index') }}">Volver al portafolio</a>
        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="warning-panel">
            <p>Crea una categoría para poder guardar un trabajo.</p>
            <a href="{{ route('admin.portfolio-categories.create') }}">Crear categoría</a>
        </div>
    @else
        <form class="admin-form portfolio-work-form" method="POST" enctype="multipart/form-data" action="{{ $work->exists ? route('admin.portfolio.update', $work) : route('admin.portfolio.store') }}">
            @csrf
            @if ($work->exists)
                @method('PUT')
            @endif

            @include('admin.portfolio.errors')

            <div class="admin-form-grid">
                <label class="admin-form-full">
                    <span>Título</span>
                    <input name="title" value="{{ old('title', $work->title) }}" maxlength="140" required>
                </label>
                <label>
                    <span>Categoría</span>
                    <select name="portfolio_category_id" required>
                        <option value="">Seleccionar categoría</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('portfolio_category_id', $work->portfolio_category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>Estado</span>
                    <select name="is_published" required>
                        <option value="0" @selected(! old('is_published', $work->is_published))>Borrador</option>
                        <option value="1" @selected(old('is_published', $work->is_published))>Publicado</option>
                    </select>
                </label>
                <label class="admin-form-full">
                    <span>Descripción del trabajo</span>
                    <textarea name="description" rows="4" maxlength="1200" required>{{ old('description', $work->description) }}</textarea>
                </label>
                <label class="admin-form-full">
                    <span>Subir fotos o videos</span>
                    <input type="file" name="uploads[]" multiple accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" aria-describedby="portfolio-upload-help">
                    <small class="form-help" id="portfolio-upload-help">JPG, PNG, WebP, MP4 o WebM. Hasta 4 archivos por guardado, de 25 MB cada uno. Un trabajo admite hasta 20 archivos.</small>
                </label>
            </div>

            @if ($work->exists && $work->media->isNotEmpty())
                <fieldset class="portfolio-admin-media">
                    <legend>Archivos del trabajo</legend>
                    <div class="portfolio-admin-media__grid">
                        @foreach ($work->media as $item)
                            <div>
                                <x-portfolio-media :item="$item" :url="route('admin.portfolio.media', $item)" :label="$work->title.' · archivo '.$loop->iteration" />
                                <label class="check-control">
                                    <input type="checkbox" name="remove_media[]" value="{{ $item->id }}" @checked(in_array($item->id, (array) old('remove_media', [])))>
                                    Quitar archivo {{ $loop->iteration }} al guardar
                                </label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            <div class="heading-actions">
                <button type="submit" class="admin-button">Guardar trabajo</button>
            </div>
        </form>
    @endif
@endsection
