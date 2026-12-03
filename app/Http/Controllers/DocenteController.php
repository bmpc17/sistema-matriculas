<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Http\Requests\StoreDocenteRequest;
use App\Http\Requests\UpdateDocenteRequest;
use Illuminate\Http\Request;
use App\Models\User;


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
    return view('docentes.create', [
        'docente' => new Docente(),
        'cuentas' => $this->cuentasDisponibles(),
    ]);
}

public function store(StoreDocenteRequest $request)
{
    Docente::create($request->validated());

    return redirect()->route('docentes.index')
        ->with('ok', 'Docente registrado correctamente.');
}

// Cuentas de rol docente que aún no tienen ficha vinculada
// (más la del propio docente cuando se edita)
private function cuentasDisponibles(?Docente $docente = null)
{
    return User::where('rol', 'docente')
        ->where(function ($q) use ($docente) {
            $q->whereDoesntHave('docente');
            if ($docente?->user_id) {
                $q->orWhere('id', $docente->user_id);
            }
        })
        ->orderBy('name')
        ->get();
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
