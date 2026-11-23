<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstudianterController extends Controller
{
    public function index(Request $request)
    {
        $estudiante = Auth::user()->estudiante;

        $prestamos = Prestamo::with('libro')
            ->where('estudiantes_id', $estudiante->id)
            ->whereNull('fecha_devolucion')
            ->orderBy('fecha_prestamo', 'desc')
            ->get();

        return view('estudiantes.VistaPanel', compact('prestamos'));
    }

    public function justificante(int $id)
    {
        $prestamo = Prestamo::with(['libro', 'estudiante.user'])->findOrFail($id);
        return view('prestamos.justificante', compact('prestamo'));
    }
}
