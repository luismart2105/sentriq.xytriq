@extends('admin.layout')

@section('title', $category->exists ? 'Editar categoría' : 'Nueva categoría')

@section('content')
    <div class="admin-heading">
        <h1>{{ $category->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>
        <a class="admin-button admin-button--secondary" href="{{ route('admin.portfolio-categories.index') }}">Ver categorías</a>
    </div>
    <form class="admin-form admin-form--narrow portfolio-work-form" method="POST" action="{{ $category->exists ? route('admin.portfolio-categories.update', $category) : route('admin.portfolio-categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        @include('admin.portfolio.errors')

        <label>
            <span>Nombre</span>
            <input name="name" value="{{ old('name', $category->name) }}" maxlength="100" required>
        </label>
        <div class="heading-actions">
            <button type="submit" class="admin-button">Guardar categoría</button>
        </div>
    </form>
@endsection
