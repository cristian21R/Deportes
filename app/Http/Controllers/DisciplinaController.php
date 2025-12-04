<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disciplina;
use App\Models\Deportista;
use Illuminate\Validation\Rule;


class DisciplinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $disciplinas = Disciplina::all();
        return view('disciplinas.index', compact("disciplinas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('disciplinas.nuevo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre_disciplina' => [
                'required',
                Rule::unique('disciplinas')->where(function ($query) use ($request) {

                    // Normalizar antes de validar
                    $nombreDisciplina = trim(
                        preg_replace('/\s+/', ' ', strtolower($request->nombre_disciplina))
                    );

                    return $query->whereRaw(
                        'LOWER(REPLACE(nombre_disciplina, "  ", " ")) = ?',
                        [$nombreDisciplina]
                    );
                }),
            ],
        ], [
            'nombre_disciplina.unique' => 'Esta disciplina ya existe.',
        ]);


        $nombreDisciplina = trim(
            preg_replace('/\s+/', ' ', strtolower($request->nombre_disciplina))
        );

        Disciplina::create([
            'nombre_disciplina' => $nombreDisciplina,
        ]);


        return redirect()->route('disciplina.index')->with('success', 'Disciplina registrada correctamente');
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
        $disciplina = Disciplina::findOrFail($id);
        return view('disciplinas.editar', compact('disciplina'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $disciplina = Disciplina::findOrFail($id);

        $request->validate([
            'nombre_disciplina' => [
                'required',
                Rule::unique('disciplinas')->ignore($disciplina->id)->where(function ($query) use ($request) {

                    $nombreDisciplina = trim(
                        preg_replace('/\s+/', ' ', strtolower($request->nombre_disciplina))
                    );

                    return $query->whereRaw(
                        'LOWER(REPLACE(nombre_disciplina, "  ", " ")) = ?',
                        [$nombreDisciplina]
                    );
                }),
            ],
        ], [
            'nombre_disciplina.unique' => 'Esta disciplina ya existe.',
        ]);

        $nombreDisciplina = trim(
            preg_replace('/\s+/', ' ', strtolower($request->nombre_disciplina))
        );

        $disciplina->update([
            'nombre_disciplina' => $nombreDisciplina,
        ]);


        return redirect()->route('disciplina.index')->with('success', 'Disciplina actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $disciplina = Disciplina::findOrFail($id);
        if ($disciplina->deportistas()->count() > 0) {
            return redirect()->route('disciplina.index')
                ->with('error', 'No se puede eliminar la disciplina porque tiene deportistas asociados.');
        }

        $disciplina->delete();
        return redirect()->route('disciplina.index')->with('success', 'Disciplina eliminada correctamente');
    }
}
