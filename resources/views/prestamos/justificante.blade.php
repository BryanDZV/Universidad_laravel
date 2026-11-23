@extends('layout')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">JUSTIFICANTE DE PRESTAMO</h2>
        </div>
        <div class="card-body">
            <p class="mb-3">
                El estudiante <strong>{{ $prestamo->estudiante->user->name }}</strong>
                con matricula <strong>{{ $prestamo->estudiante->matricula }}</strong>
                de la carrera de <strong>{{ $prestamo->estudiante->carrera }}</strong>
                ha retirado el libro <strong>{{ $prestamo->libro->titulo }}</strong>
                el dia <strong>{{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d-m-Y') }}</strong>.
            </p>

            @if(\Carbon\Carbon::parse($prestamo->fecha_prestamo)->diffInDays(\Carbon\Carbon::today()) > 7)
                <div class="alert alert-danger text-center fw-bold border border-danger" role="alert">
                    El prestamo ha vencido, el alumno debe pagar multa de retraso
                </div>
            @endif
        </div>
    </div>

@endsection