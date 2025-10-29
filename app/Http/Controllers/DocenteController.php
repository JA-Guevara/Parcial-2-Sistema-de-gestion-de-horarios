<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;


class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::orderBy('nombre')->paginate(10);
        return view('docentes.index', compact('docentes'));
    }

    public function create()
    {
        return view('docentes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:docentes,correo',
            'ci' => 'required|string|max:20|unique:docentes,ci',
            'profesion' => 'nullable|string|max:255',
            'carga_horaria_total' => 'nullable|integer|min:0',
        ]);

        Docente::create($validated);

        return redirect()->route('docentes.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    public function edit($id)
    {
        $docente = Docente::findOrFail($id);
        return view('docentes.edit', compact('docente'));
    }

    public function update(Request $request, $id)
    {
        $docente = Docente::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:docentes,correo,' . $docente->id,
            'ci' => 'required|string|max:20|unique:docentes,ci,' . $docente->id,
            'profesion' => 'nullable|string|max:255',
            'carga_horaria_total' => 'nullable|integer|min:0',
            'estado' => 'boolean',
        ]);

        $docente->update($validated);

        return redirect()->route('docentes.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    public function destroy($id)
    {
        $docente = Docente::findOrFail($id);
        $docente->delete();

        return redirect()->route('docentes.index')
            ->with('success', 'Docente eliminado correctamente.');
    }


}
