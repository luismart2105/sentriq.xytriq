@extends('admin.layout')

@section('title', 'Categorías del portafolio')

@section('content')
    <div class="admin-heading">
        <h1>Categorías del portafolio</h1>
        <div class="heading-actions">
            <a class="admin-button admin-button--secondary" href="{{ route('admin.portfolio.index') }}">Ver trabajos</a>
            <a class="admin-button" href="{{ route('admin.portfolio-categories.create') }}">Nueva categoría</a>
        </div>
    </div>

    @include('admin.portfolio.errors')

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Categoría</th><th>Trabajos</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->works_count }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.portfolio-categories.edit', $category) }}">Editar</a>
                                @if ($category->works_count === 0)
                                    <form method="POST" action="{{ route('admin.portfolio-categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                        @csrf @method('DELETE')
                                        <button type="submit">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-cell">Todavía no hay categorías.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
