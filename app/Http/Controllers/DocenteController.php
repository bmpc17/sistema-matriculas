<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Http\Requests\StoreDocenteRequest;
use App\Http\Requests\UpdateDocenteRequest;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $buscar       = trim($request->input('buscar', ''));
    $especialidad = $request->input('especialidad');
    $estado       = $request->input('estado', 'activos');

    $docentes = Docente::query()
        ->deEspecialidad($especialidad)
        ->when($estado === 'activos', fn ($q) => $q->activos())
        ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
        ->when($buscar, function ($q, $buscar) {
            $q->where(function ($q) use ($buscar) {
                $q->where('apellidos', 'ilike', "%$buscar%")
                  ->orWhere('dni', 'like', "$buscar%")
                  ->orWhere('codigo_plaza', 'like', "$buscar%");
            });
        })
        ->withCount('matriculas')
        ->orderBy('apellidos')
        ->paginate(10)
        ->withQueryString();

    return view('docentes.index',
        compact('docentes', 'buscar', 'especialidad', 'estado'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDocenteRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Docente $docente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Docente $docente)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDocenteRequest $request, Docente $docente)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Docente $docente)
    {
        //
    }
}
