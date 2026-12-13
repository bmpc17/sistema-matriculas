<?php

namespace App\Policies;

use App\Models\Matricula;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MatriculaPolicy
{
    public function view(User $user, Matricula $matricula): Response
    {
        return $this->permitirSiEsSuya($user, $matricula);
    }

    public function cambiarEstado(User $user, Matricula $matricula): Response
    {
        return $this->permitirSiEsSuya($user, $matricula);
    }

    private function permitirSiEsSuya(User $user, Matricula $matricula): Response
    {
        if ($user->tieneRol('administrador', 'secretaria')) {
            return Response::allow();
        }

        $esSuya = $user->tieneRol('docente')
            && (int) $user->docente?->id === (int) $matricula->docente_id;

        return $esSuya
            ? Response::allow()
            : Response::deny('Esta matrícula no pertenece a tu carga asignada.');
    }
}