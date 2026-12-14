<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Calificacion;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeguimientoAcademicoController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderSeccion($request, 'ambos');
    }

    public function asistencia(Request $request)
    {
        return $this->renderSeccion($request, 'asistencia');
    }

    public function notas(Request $request)
    {
        return $this->renderSeccion($request, 'notas');
    }

    private function renderSeccion(Request $request, string $seccion)
    {
        $request->validate([
            'matricula_id' => ['nullable', 'integer', 'exists:matriculas,id'],
            'fecha'        => ['nullable', 'date'],
        ]);

        $usuario = $request->user();
        $fecha   = $request->input('fecha') ?: now()->toDateString();

        $matriculas = Matricula::query()
            ->visiblesPara($usuario)
            ->where('estado', Matricula::ESTADO_CONFIRMADA)
            ->with(['estudiante', 'gradoSeccion', 'docente'])
            ->orderByDesc('id')
            ->get();

        $matriculaSeleccionada = null;

        if ($request->filled('matricula_id')) {
            $matriculaSeleccionada = $matriculas->firstWhere('id', $request->integer('matricula_id'));
            abort_if(! $matriculaSeleccionada, 403,
                'No tienes permiso para acceder a este estudiante.');
        } else {
            $matriculaSeleccionada = $matriculas->first();
        }

        $asistenciasDelDia = collect();
        $calificaciones    = collect();
        $promedioGeneral   = null;
        $estadoGeneral     = 'Sin notas';

        if ($matriculaSeleccionada) {
            $matriculaSeleccionada->load(['asistencias', 'calificaciones']);

            $asistenciasDelDia = $matriculaSeleccionada->asistencias
                ->filter(fn (Asistencia $a) => $a->fecha?->toDateString() === $fecha);

            $calificaciones = $matriculaSeleccionada->calificaciones->sortBy('id');

            $promediosValidos = $calificaciones
                ->map(fn (Calificacion $c) => $c->promedio)
                ->filter(fn ($p) => ! is_null($p));

            if ($promediosValidos->isNotEmpty()) {
                $promedioGeneral = round($promediosValidos->avg(), 2);
                $estadoGeneral   = $promedioGeneral >= 11 ? 'Aprobado' : 'Desaprobado';
            }
        }

        $rutaForm = match ($seccion) {
            'asistencia' => route('seguimiento.asistencia'),
            'notas'      => route('seguimiento.notas'),
            default      => route('seguimiento.index'),
        };

        return view('seguimiento.index', [
            'matriculas'            => $matriculas,
            'matriculaSeleccionada' => $matriculaSeleccionada,
            'fecha'                 => $fecha,
            'asistenciasDelDia'     => $asistenciasDelDia,
            'calificaciones'        => $calificaciones,
            'promedioGeneral'       => $promedioGeneral,
            'estadoGeneral'         => $estadoGeneral,
            'seccionActiva'         => $seccion,
            'rutaForm'              => $rutaForm,
        ]);
    }

    public function guardarAsistencia(Request $request)
    {
        if (! $request->user()->tieneRol('docente')) {
            abort(403, 'Solo el docente asignado puede registrar asistencias.');
        }

        $datos = $request->validate([
            'matricula_id' => ['required', 'integer', 'exists:matriculas,id'],
            'fecha'        => ['required', 'date', 'before_or_equal:today'],
            'estado'       => ['required', Rule::in(Asistencia::ESTADOS)],
            'observacion'  => ['nullable', 'string', 'max:255'],
        ], [
            'matricula_id.required' => 'Selecciona una matrícula.',
            'fecha.required'        => 'Indica la fecha de asistencia.',
            'fecha.before_or_equal' => 'No puedes registrar asistencia en una fecha futura.',
            'estado.required'       => 'Selecciona un estado de asistencia.',
            'estado.in'             => 'El estado de asistencia no es válido.',
        ]);

        $matricula = Matricula::findOrFail($datos['matricula_id']);

        if ((int) $matricula->docente_id !== (int) $request->user()->docente?->id) {
            abort(403, 'Esta matrícula no pertenece a tu carga asignada.');
        }

        if (! $matricula->esEditable()) {
            return back()->with('error',
                'No se puede registrar asistencia en una matrícula culminada o cancelada.');
        }

        Asistencia::updateOrCreate(
            [
                'matricula_id' => $matricula->id,
                'fecha'        => $datos['fecha'],
            ],
            [
                'estado'      => $datos['estado'],
                'observacion' => $datos['observacion'] ?? null,
            ]
        );

        return redirect()->route('seguimiento.asistencia', [
            'matricula_id' => $matricula->id,
            'fecha'        => $datos['fecha'],
        ])->with('ok', 'Asistencia guardada correctamente.');
    }

    public function guardarCalificacion(Request $request)
    {
        if (! $request->user()->tieneRol('docente')) {
            abort(403, 'Solo el docente asignado puede registrar calificaciones.');
        }

        $datos = $request->validate([
            'matricula_id' => ['required', 'integer', 'exists:matriculas,id'],
            'trimestre_1'  => ['nullable', 'numeric', 'min:0', 'max:20'],
            'trimestre_2'  => ['nullable', 'numeric', 'min:0', 'max:20'],
            'trimestre_3'  => ['nullable', 'numeric', 'min:0', 'max:20'],
            'observacion'  => ['nullable', 'string', 'max:255'],
        ], [
            'matricula_id.required' => 'Selecciona un estudiante.',
            'trimestre_1.min'       => 'Trimestre 1 mínimo es 0.',
            'trimestre_1.max'       => 'Trimestre 1 máximo es 20.',
            'trimestre_2.min'       => 'Trimestre 2 mínimo es 0.',
            'trimestre_2.max'       => 'Trimestre 2 máximo es 20.',
            'trimestre_3.min'       => 'Trimestre 3 mínimo es 0.',
            'trimestre_3.max'       => 'Trimestre 3 máximo es 20.',
        ]);

        if (
            is_null($datos['trimestre_1'] ?? null) &&
            is_null($datos['trimestre_2'] ?? null) &&
            is_null($datos['trimestre_3'] ?? null)
        ) {
            return back()->withInput()->with('error', 'Ingresa al menos una nota en Trimestre 1, 2 o 3.');
        }

        $matricula = Matricula::findOrFail($datos['matricula_id']);

        if ((int) $matricula->docente_id !== (int) $request->user()->docente?->id) {
            abort(403, 'Este estudiante no pertenece a tu carga asignada.');
        }

        if (! $matricula->esEditable()) {
            return back()->with('error', 'No se pueden modificar notas de una matrícula no editable.');
        }

        Calificacion::updateOrCreate(
            ['matricula_id' => $matricula->id],
            [
                'trimestre_1' => $datos['trimestre_1'] ?? null,
                'trimestre_2' => $datos['trimestre_2'] ?? null,
                'trimestre_3' => $datos['trimestre_3'] ?? null,
                'observacion' => $datos['observacion'] ?? null,
            ]
        );

        return redirect()->route('seguimiento.notas', [
            'matricula_id' => $matricula->id,
        ])->with('ok', 'Notas guardadas correctamente.');
    }
}