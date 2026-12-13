<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\GradoSeccion;
use App\Models\Matricula;
use Illuminate\Http\Request;

class CargaAcademicaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'anio'    => ['nullable', 'integer', 'min:2024', 'max:2030'],
            'docente' => ['nullable', 'integer'],
        ]);

        $usuario   = $request->user();
        $esDocente = $usuario->tieneRol('docente');
        $anio      = $request->integer('anio') ?: now()->year;

        $docentes = Docente::activos()->orderBy('apellidos')->get();
        $docente  = $esDocente
            ? $usuario->docente
            : ($docentes->firstWhere('id', $request->integer('docente'))
                ?? $docentes->first());

        abort_if(! $docente, 403,
            'Tu cuenta no está vinculada a una ficha de docente. Pide al administrador que la vincule.');

        $matriculas = Matricula::query()
            ->where('docente_id', $docente->id)
            ->whereYear('fecha_hora', $anio)
            ->where('estado', '!=', Matricula::ESTADO_CANCELADA)
            ->with(['estudiante', 'gradoSeccion'])
            ->get()
            ->sortBy(fn ($m) => $m->estudiante->apellidos);

        $secciones = GradoSeccion::withCount([
            'matriculas as ocupadas_count' => fn ($q) => $q
                ->whereYear('fecha_hora', $anio)
                ->whereIn('estado', Matricula::ESTADOS_ACTIVOS),
        ])->orderBy('grado')->orderBy('seccion')->get();

        return view('carga-academica.index', [
            'anio'       => $anio,
            'docente'    => $docente,
            'docentes'   => $docentes,
            'esDocente'  => $esDocente,
            'matriculas' => $matriculas,
            'secciones'  => $secciones,
        ]);
    }
}