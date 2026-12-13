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
        $request->validate([
            'matricula_id' => ['nullable', 'integer', 'exists:matriculas,id'],
            'fecha'        => ['nullable', 'date'],
        ]);

        $usuario = $request->user();
        $fecha   = $request->input('fecha') ?: now()->toDateString();

        $matriculas = Matricula::query()
            ->visiblesPara($usuario)
            ->whereIn('estado', [
                Matricula::ESTADO_CONFIRMADA,
                Matricula::ESTADO_CULMINADA,
                Matricula::ESTADO_PENDIENTE,
            ])
            ->with(['estudiante', 'gradoSeccion', 'docente'])
            ->orderByDesc('id')
            ->get();

        $matriculaSeleccionada = null;

        if ($request->filled('matricula_id')) {
            $matriculaSeleccionada = $matriculas->firstWhere('id', $request->integer('matricula_id'));
            abort_if(! $matriculaSeleccionada, 403,
                'No tienes permiso para acceder al seguimiento de esta matrícula.');
        } else {
            $matriculaSeleccionada = $matriculas->first();
        }

        $asistenciasDelDia = collect();
        $calificaciones    = collect();

        if ($matriculaSeleccionada) {
            $matriculaSeleccionada->load(['asistencias', 'calificaciones']);

            $asistenciasDelDia = $matriculaSeleccionada->asistencias
                ->filter(fn (Asistencia $a) => $a->fecha?->toDateString() === $fecha);

            $calificaciones = $matriculaSeleccionada->calificaciones
                ->sortByDesc('id');
        }

        return view('seguimiento.index', [
            'matriculas'            => $matriculas,
            'matriculaSeleccionada' => $matriculaSeleccionada,
            'fecha'                 => $fecha,
            'asistenciasDelDia'     => $asistenciasDelDia,
            'calificaciones'        => $calificaciones,
        ]);
    }

    public function guardarAsistencia(Request $request)
    {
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

        return redirect()->route('seguimiento.index', [
            'matricula_id' => $matricula->id,
            'fecha'        => $datos['fecha'],
        ])->with('ok', 'Asistencia guardada correctamente.');
    }

    public function guardarCalificacion(Request $request)
    {
        $datos = $request->validate([
            'matricula_id' => ['required', 'integer', 'exists:matriculas,id'],
            'periodo'      => ['required', 'string', 'max:30'],
            'area'         => ['required', 'string', 'max:100'],
            'nota'         => ['required', 'numeric', 'min:0', 'max:20'],
            'observacion'  => ['nullable', 'string', 'max:255'],
        ], [
            'matricula_id.required' => 'Selecciona una matrícula.',
            'periodo.required'      => 'Indica el periodo académico.',
            'area.required'         => 'Indica el área o curso.',
            'nota.required'         => 'Ingresa una calificación.',
            'nota.min'              => 'La nota mínima es 0.',
            'nota.max'              => 'La nota máxima es 20.',
        ]);

        $matricula = Matricula::findOrFail($datos['matricula_id']);

        if (! $matricula->esEditable()) {
            return back()->with('error',
                'No se pueden agregar calificaciones a una matrícula culminada o cancelada.');
        }

        Calificacion::create([
            'matricula_id' => $matricula->id,
            'periodo'      => $datos['periodo'],
            'area'         => $datos['area'],
            'nota'         => $datos['nota'],
            'observacion'  => $datos['observacion'] ?? null,
        ]);

        return redirect()->route('seguimiento.index', [
            'matricula_id' => $matricula->id,
        ])->with('ok', 'Calificación registrada correctamente.');
    }
}