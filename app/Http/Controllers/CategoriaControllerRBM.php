<?php

namespace App\Http\Controllers;

use App\Models\CategoriaRBM;
use Illuminate\Http\Request;

class CategoriaControllerRBM extends Controller
{
    // GET
    public function index()
    {
        $categorias = CategoriaRBM::orderBy('nombre')->get();
        return view('index', compact('categorias'));
    }

    // POST
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|unique:categorias_rbm,nombre',
            'descripcion' => 'required|string',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
        ]);

        CategoriaRBM::create($validated);

        return redirect()
            ->route('categorias-rbm.index')
            ->with('status', 'Categoría creada correctamente');
    }

    public function show($id)
    {
        $categoria = CategoriaRBM::findOrFail($id);

        return view('show', compact('categoria'));
    }
}
