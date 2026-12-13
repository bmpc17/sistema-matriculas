<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DocenteUsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = Docente::orderBy('id')->get();

        foreach ($docentes as $docente) {
            // Si este docente ya tiene un usuario asignado (user_id), lo saltamos
            if (! empty($docente->user_id) && User::whereKey($docente->user_id)->exists()) {
                continue;
            }

            $base = Str::slug(($docente->nombres ?? 'docente') . '.' . ($docente->apellidos ?? $docente->id), '.');
            $correo = $base . '@colegio.test';

            if (User::where('email', $correo)->exists()) {
                $correo = $base . '.' . $docente->id . '@colegio.test';
            }

            $usuario = new User();
            $usuario->name = trim(($docente->nombres ?? '') . ' ' . ($docente->apellidos ?? ''));
            $usuario->email = $correo;
            $usuario->password = Hash::make('Docente123*');

            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'rol')) {
                $usuario->rol = 'docente';
            }

            $usuario->save();

            if (method_exists($usuario, 'asignarRol')) {
                $usuario->asignarRol('docente');
            }

            // Enlazamos el docente con su nuevo usuario
            $docente->update(['user_id' => $usuario->id]);
        }
    }
}