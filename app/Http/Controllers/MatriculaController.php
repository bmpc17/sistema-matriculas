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

        $usuario = $request->user();

        $query = Matricula::query()
            ->visiblesPara($usuario)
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
            ->latest('id');

        if ($usuario?->tieneRol('docente')) {
            $query->where('estado', Matricula::ESTADO_CONFIRMADA);

            $docenteId = $usuario->docente?->id;
            if ($docenteId) {
                $query->where('docente_id', $docenteId);
            }
        }

        $matriculas = $query->paginate(15)->withQueryString();

        return view('matriculas.index', [
            'matriculas' => $matriculas,
            'docentes'   => Docente::orderBy('apellidos')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $matricula = new Matricula([
            'estudiante_id'    => $request->query('estudiante'),
            'grado_seccion_id' => $request->query('seccion'),
            'docente_id'       => $request->query('docente'),
            'fecha_hora'       => $request->query('fecha', now()->format('Y-m-d\TH:i')),
        ]);

        return view('matriculas.create', $this->datosFormulario($matricula));
    }

    public function store(StoreMatriculaRequest $request)
    {
        $matricula = Matricula::create(
            $this->datosDe($request) + ['estado' => Matricula::ESTADO_CONFIRMADA]
        );

        return redirect()->route('matriculas.show', $matricula)
            ->with('ok', 'Matrícula registrada y confirmada correctamente para el '
                . $matricula->fecha_hora->format('d/m/Y') . '.');
    }

    public function show(Request $request, Matricula $matricula)
    {
        if ($request->user()?->tieneRol('docente')) {
            abort(403, 'Los docentes no tienen acceso a la ficha de matrícula.');
        }

        Gate::authorize('view', $matricula);

        $matricula->load(['estudiante', 'docente', 'gradoSeccion']);

        return view('matriculas.show', compact('matricula'));
    }

    public function edit(Matricula $matricula)
    {
        if (! $matricula->esEditable()) {
            return $this->rechazarEdicion($matricula);
        }

        return view('matriculas.edit', $this->datosFormulario($matricula));
    }

    public function update(UpdateMatriculaRequest $request, Matricula $matricula)
    {
        if (! $matricula->esEditable()) {
            return $this->rechazarEdicion($matricula);
        }

        $matricula->update($this->datosDe($request));

        return redirect()->route('matriculas.show', $matricula)
            ->with('ok', 'Matrícula actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, Matricula $matricula)
    {
        Gate::authorize('cambiarEstado', $matricula);

        $nuevo = $request->validate([
            'estado' => ['required', Rule::in(Matricula::ESTADOS)],
        ], [
            'estado.required' => 'Indica el nuevo estado.',
            'estado.in'       => 'El estado indicado no es válido.',
        ])['estado'];

        if (! in_array($nuevo, $matricula->transicionesPermitidas(), true)) {
            return back()->with('error',
                "No se puede pasar de «{$matricula->estado}» a «{$nuevo}».");
        }

        $matricula->update(['estado' => $nuevo]);

        $mensaje = match ($nuevo) {
            Matricula::ESTADO_CONFIRMADA => 'La matrícula fue confirmada correctamente.',
            Matricula::ESTADO_CANCELADA  => 'La matrícula fue cancelada.',
            Matricula::ESTADO_CULMINADA  => 'La matrícula fue culminada; ya no permite ediciones ni nuevos registros académicos.',
            default                      => "La matrícula ahora está {$nuevo}.",
        };

        return back()->with('ok', $mensaje);
    }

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
                'matriculas as ocupadas_count' => fn ($q) => $q->whereIn('estado', Matricula::ESTADOS_ACTIVOS),
            ])->orderBy('grado')->orderBy('seccion')->get(),
            'docentes'    => Docente::activos()->orderBy('apellidos')->get(),
        ];
    }

    private function datosDe(MatriculaRequest $request): array
    {
        $datos = $request->validated();
        $inicio = Carbon::parse($datos['fecha_hora']);

        return [
            'estudiante_id'    => $datos['estudiante_id'],
            'grado_seccion_id' => $datos['grado_seccion_id'],
            'docente_id'       => $datos['docente_id'],
            'fecha_hora'       => $inicio,
            'fecha_hora_fin'   => $inicio->copy()->addMinutes(30),
        ];
    }

    private function rechazarEdicion(Matricula $matricula)
    {
        return redirect()->route('matriculas.show', $matricula)->with('error',
            'Una matrícula cancelada o culminada ya no se puede editar.');
    }
}