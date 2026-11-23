@extends('layout')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h4 mb-2">Bienvenido/a, {{ Auth::user()->name }}</h1>
            <p class="text-muted mb-4">Rol actual: <strong>{{ Auth::user()->role }}</strong></p>
            <hr>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                {{-- Formulario de cierre de sesión --}}
                @csrf
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('¿Estás seguro de que deseas cerrar sesión?')">
                    Cerrar Sesión
                </button>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Listado de Entidad</h2>
                <a href="{{ route('libros.create') }}" class="btn btn-primary">Nuevo Registro</a>
            </div>

            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>ISBN</th>
                            <th>TITULO</th>
                            <th>AUTOR</th>
                            <th>EJEMPLARES</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($libros as $libro)
                            <tr>
                                <td>{{ $libro->id }}</td>
                                <td>{{ $libro->isbn }}</td>
                                <td>{{ $libro->titulo }}</td>
                                <td>{{ $libro->autor }}</td>
                                <td>{{ $libro->ejemplares }}</td>
                                <td class="text-end">
                                    <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Borrar?')">Borrar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px;">
                {{ $libros->links() }}
            </div>


        </div>

    </div>
@endsection