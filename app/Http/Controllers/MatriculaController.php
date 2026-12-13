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
    public function create(Request $request)
    {
        $matricula = new Matricula([
            'estudiante_id'    => $request->query('estudiante'),
            'grado_seccion_id' => $request->query('seccion'),
            'docente_id'       => $request->query('docente'),
            'anio_lectivo'     => $request->query('anio', now()->year),
            'fecha_matricula'  => $request->query('fecha', today()->toDateString()),
        ]);

        return view('matriculas.create', $this->datosFormulario($matricula));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMatriculaRequest $request)
    {
        $matricula = Matricula::create(
            $this->datosDe($request) + ['estado' => 'pendiente']
        );

        return redirect()->route('matriculas.show', $matricula)
            ->with('ok', 'Matrícula registrada correctamente para el '
                . $matricula->fecha_matricula->format('d/m/Y') . '.');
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

    private function datosFormulario(Matricula $matricula): array
    {
        return [
            'matricula'   => $matricula,
            'estudiantes' => Estudiante::orderBy('apellidos')->orderBy('nombres')->get(),
            'secciones'   => GradoSeccion::withCount([
                'matriculas as ocupadas_count' => fn ($q) => $q->whereIn('estado', Matricula::ACTIVAS),
            ])->orderBy('grado')->orderBy('seccion')->get(),
            'docentes'    => Docente::activos()->orderBy('apellidos')->get(),
        ];
    }

    private function datosDe(MatriculaRequest $request): array
    {
        $datos = $request->validated();

        return [
            'estudiante_id'    => $datos['estudiante_id'],
            'grado_seccion_id' => $datos['grado_seccion_id'],
            'docente_id'       => $datos['docente_id'],
            'anio_lectivo'     => $datos['anio_lectivo'],
            'fecha_matricula'  => $datos['fecha_matricula'],
            'observaciones'    => $datos['observaciones'] ?? null,
        ];
    }
}