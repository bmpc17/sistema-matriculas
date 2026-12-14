<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f4f6f9; display: flex; flex-direction: column; min-height: 100vh; }
        .navbar-colegio { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); }
        main { flex: 1; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-colegio shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ auth()->check() ? route('inicio') : route('login') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>{{ config('app.name') }}
            </a>

            @auth
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuPrincipal">
                    @php
                        $esDocente = auth()->user()?->tieneRol('docente');
                    @endphp

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">
                                <i class="bi bi-house-door me-1"></i>Inicio
                            </a>
                        </li>

                        @if (! $esDocente)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('estudiantes.*') ? 'active' : '' }}" href="{{ route('estudiantes.index') }}">
                                    <i class="bi bi-people me-1"></i>Estudiantes
                                </a>
                            </li>
                        @endif

                        @if (auth()->user()->tieneRol('administrador'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('docentes.*') ? 'active' : '' }}" href="{{ route('docentes.index') }}">
                                    <i class="bi bi-person-badge me-1"></i>Docentes
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">
                                    <i class="bi bi-person-gear me-1"></i>Usuarios
                                </a>
                            </li>
                        @endif

                        @if (! $esDocente)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('carga-academica') ? 'active' : '' }}" href="{{ route('carga-academica') }}">
                                    <i class="bi bi-door-open me-1"></i>Grados y Secciones
                                </a>
                            </li>
                        @endif

                        @if ($esDocente)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('matriculas.*') ? 'active' : '' }}" href="{{ route('matriculas.index') }}">
                                    <i class="bi bi-person-check me-1"></i>Matriculados
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seguimiento.asistencia') ? 'active' : '' }}" href="{{ route('seguimiento.asistencia') }}">
                                    <i class="bi bi-calendar-check me-1"></i>Asistencia
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seguimiento.notas') ? 'active' : '' }}" href="{{ route('seguimiento.notas') }}">
                                    <i class="bi bi-journal-text me-1"></i>Notas
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('matriculas.*') ? 'active' : '' }}" href="{{ route('matriculas.index') }}">
                                    <i class="bi bi-journal-check me-1"></i>Matrículas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seguimiento.*') ? 'active' : '' }}" href="{{ route('seguimiento.index') }}">
                                    <i class="bi bi-clipboard-data me-1"></i>Notas y Asistencias
                                </a>
                            </li>
                        @endif
                    </ul>

                    <div class="d-flex align-items-center gap-3 text-white">
                        <small>
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }} · <strong>{{ auth()->user()->nombreRol() }}</strong>
                        </small>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-box-arrow-right me-1"></i> Salir
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container my-4">
        @if (session('ok'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('ok') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="bg-white border-top py-3 mt-auto text-center text-muted">
        <small>DSI406 · Tecnología Backend · IES Túpac Amaru &mdash; Desarrollado por Bruno Manuel Pauccar Condori</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>