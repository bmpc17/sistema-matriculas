# Sistema Web de Gestión de Matrículas y Seguimiento Académico
Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL)[cite: 3, 5].
## Requisitos
- PHP 8.3 o superior con pdo_pgsql[cite: 5]
- Composer 2 y PostgreSQL[cite: 5]
## Instalación
1. git clone https://github.com/bmpc17/sistema-matriculas.git[cite: 1, 2]
2. cd sistema-matriculas
3. composer install[cite: 5]
4. copy .env.example .env (y completar DB_PASSWORD)[cite: 5]
5. php artisan key:generate[cite: 5]
6. Crear la base de datos sistema_matriculas en PostgreSQL[cite: 1, 5]
7. php artisan migrate[cite: 5]
8. php artisan serve[cite: 5]

Autor: BRUNO MANUEL PAUCCAR CONDORI

## Datos de prueba
Comando para reconstruir y poblar la base de datos:
`php artisan migrate:fresh --seed`

| Usuario                 | Rol           | Contraseña |
|-------------------------|---------------|------------|
| director@colegio.test   | administrador | password   |
| docente@colegio.test    | docente       | password   |
| secretaria@colegio.test | secretaria    | password   |


## Guía 07 · Seguimiento Académico, Notas por Trimestres y Usuarios de Docentes

### Funcionalidades implementadas
- **Notas y Asistencias (`seguimiento-academico`):** registro de asistencias diarias y calificaciones por **Trimestre 1**, **Trimestre 2** y **Trimestre 3**, con cálculo automático de promedio final y estado del alumno (*Aprobado* / *Desaprobado* / *Pendiente*).
- **Filtro de matrículas confirmadas:** en el seguimiento académico solo se listan estudiantes con matrícula en estado `confirmada` y visibles para el usuario autenticado.
- **Control de acceso por rol:** los **Docentes** y **Administradores** pueden registrar notas; **Secretaría** solo consulta las calificaciones registradas.
- **Cuentas de usuario para docentes:** seeder `DocenteUsuariosSeeder` vinculado mediante `docentes.user_id` para asignar acceso a los docentes registrados.

### Cuentas de acceso de docentes (generadas por seeder)
Contraseña inicial de las cuentas creadas con `DocenteUsuariosSeeder`: `Docente123*`

| Docente | Correo | ID Usuario |
| :--- | :--- | :---: |
| Rodriguez Braun, Maryam | `maryam.rodriguez.braun@colegio.test` | 4 |
| Upton Wisozk, Danika | `danika.upton.wisozk@colegio.test` | 5 |
| Zulauf Gottlieb, Justyn | `justyn.zulauf.gottlieb@colegio.test` | 6 |
| Jast Beatty, London | `london.jast.beatty@colegio.test` | 7 |
| Gottlieb Gibson, Missouri | `missouri.gottlieb.gibson@colegio.test` | 8 |
| Boyer Rohan, Joanny | `joanny.boyer.rohan@colegio.test` | 9 |
```[cite: 10]

¿Te gustaría agregar algo más a ese bloque del `README.md` o hacemos el commit con esto?



## Módulo de Matrículas y Carga Académica (Guía 06)

### Permisos por rol en Matrículas
| Acción | Administrador | Secretaría | Docente |
| :--- | :---: | :---: | :---: |
| Ver listado y ficha de matrículas | ✔ Todas | ✔ Todas | ✔ Solo las suyas (`MatriculaPolicy`) |
| Registrar y editar matrículas | ✔ | ✔ | ✖ (`403`) |
| Confirmar o anular matrícula | ✔ | ✔ | ✔ Solo las suyas (`MatriculaPolicy`) |
| Consultar grados, secciones y carga docente | ✔ Todos | ✔ Todos | ✔ Solo su carga asignada |

### Reglas de negocio implementadas
* **RN02 (Control de duplicidad y aforo):** Impide registrar dos matrículas activas para un mismo estudiante en el mismo año lectivo y verifica vacantes disponibles en el grado y sección.
* **RN03 (Fecha válida y zona horaria):** Configura `APP_TIMEZONE=America/Lima` y rechaza fechas de matrícula anteriores al día actual.
* **RN04 (Docentes activos):** Solo permite asignar docentes con estado activo (`Docente::activos()`).
* **RN06 (Bloqueo de ciclo de vida):** Impide editar matrículas en estado `culminada` o `anulada`.