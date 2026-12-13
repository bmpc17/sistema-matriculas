<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatriculaRequest;
use App\Http\Requests\StoreMatriculaRequest;
use App\Http\Requests\UpdateMatriculaRequest;
use App\Models\Docente;
use App\Models\Estudiante;
use App\Models\GradoSeccion;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MatriculaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'fecha'   => ['nullable', 'date_format:Y-m-d'],
            'estado'  => ['nullable', Rule::in(Matricula::ESTADOS)],
            'docente' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
        ]);

        $matriculas = Matricula::query()
            ->visiblesPara($request->user())
            ->with(['estudiante', 'docente', 'gradoSeccion'])
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('docente'),
                fn ($q) => $q->where('docente_id', $request->input('docente')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('estudiante', function ($e) use ($buscar) {
                    $e->where(function ($e) use ($buscar) {
                        $e->where('apellidos', 'ilike', "%$buscar%")
                          ->orWhere('dni', 'like', "$buscar%");
                    });
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('matriculas.index', [
            'matriculas' => $matriculas,
            'docentes'   => Docente::orderBy('apellidos')->get(),
        ]);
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
    public function store(StoreMatriculaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Matricula $matricula)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matricula $matricula)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMatriculaRequest $request, Matricula $matricula)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matricula $matricula)
    {
        //
    }
}