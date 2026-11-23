<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //metodo estatico

    public function index()
    {
        $libros = Libro::paginate(5);

        return view('bibliotecarios.vistaBiblioteca', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('libros.vistaCreacion');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar
        $validated = $request->validate([
            'isbn' => ['required', 'size:13'],
            'titulo' => ['required', 'string'],
            'autor' => ['required', 'string'],
            'ejemplares' => ['required', 'integer', 'min:1'],
        ]);
        // 2. Validación Manual Obligatoria
        if (!Libro::comprobarIsbnLibre($request->isbn)) {
            return back()
                ->withErrors(['isbn_error' => 'El ISBN ya existe en el catálogo'])
                ->withInput(); // Mantiene los datos del formulario
        }
        //creamos
        Libro::create($validated);
        //redirigimos
        return redirect()->route('bibliotecarios.panel');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
