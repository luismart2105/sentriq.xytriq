@extends('admin.layout')

@section('title', 'Portafolio')

@section('content')
    <div class="admin-heading">
        <h1>Portafolio</h1>
        <div class="heading-actions">
            <a class="admin-button admin-button--secondary" href="{{ route('admin.portfolio-categories.index') }}">Categorías</a>
            <a class="admin-button" href="{{ route('admin.portfolio.create') }}">Nuevo trabajo</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Trabajo</th><th>Categoría</th><th>Archivos</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse ($works as $work)
                    <tr>
                        <td><strong>{{ $work->title }}</strong></td>
                        <td>{{ $work->category->name }}</td>
                        <td>{{ $work->media_count }}</td>
                        <td><span @class(['status-pill', 'is-active' => $work->is_published])>{{ $work->is_published ? 'Publicado' : 'Borrador' }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.portfolio.edit', $work) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.portfolio.destroy', $work) }}" onsubmit="return confirm('¿Eliminar este trabajo y sus archivos?')">
                                    @csrf @method('DELETE')
                                    <button type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Todavía no hay trabajos en el portafolio.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $works->links() }}</div>
@endsection
