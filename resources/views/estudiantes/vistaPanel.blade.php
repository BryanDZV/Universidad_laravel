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
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha Prestamo</th>
                            <th>Titulo del Libro</th>
                            <th>Autor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestamos as $prestamo)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d-m-Y') }}</td>
                                <td>{{ $prestamo->libro->titulo }}</td>
                                <td>{{ $prestamo->libro->autor }}</td>
                                <td>
                                    <a href="{{ route('prestamo.justificante', $prestamo->id) }}"
                                        class="btn btn-sm btn-primary">Ver Justificante</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No tienes libros pendientes de devolver.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>





        </div>

    </div>
@endsection