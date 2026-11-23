@extends('layout')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Crear Registro</div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif
        <div class="card-body">
            <form action="{{ route('libros.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                        value="{{ old('isbn', $item->isbn ?? '') }}" required size="13">
                    @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">TITULO</label>
                    <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                        value="{{ old('titulo', $item->titulo ?? '') }}" required>
                    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Autor</label>
                    <input type="text" name="autor" class="form-control @error('autor') is-invalid @enderror"
                        value="{{ old('autor', $item->autor ?? '') }}" required>
                    @error('autor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">ejemplares</label>
                    <input type="number" class="form-control" name="ejemplares" id="" aria-describedby="helpId"
                        placeholder="ejemplares" value="{{ old('ejemplares', $item->ejemplares ?? '') }}" required min="1">
                    @error('ejemplares') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>



                <div class="mt-4">
                    <a href="{{ route('libros.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endsection