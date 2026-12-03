# Pruebas de autenticación y roles (Guía 05)

Fecha: 03/12/2026 · Responsable: Bruno Manuel Pauccar Condori

| Caso | Acción / Descripción | Resultado esperado | RF / RN | Resultado | Observación |
|------|----------------------|--------------------|---------|-----------|-------------|
| CP01 | Ingresar como admin con datos correctos | Inicio con «Administrador» y botón Salir | RF01 | OK | |
| CP02 | Contraseña equivocada | «Correo o contraseña incorrectos.» y conserva correo | RF01 | OK | |
| CP03 | Correo que no existe | Mismo mensaje del CP02 | RF01 | OK | |
| CP04 | Enviar formulario vacío | Dos mensajes de campo obligatorio | RF01 | OK | |
| CP05 | Seis intentos fallidos seguidos | 429 Too Many Requests | RF01 | OK | |
| CP06 | Sin sesión, abrir /estudiantes | Redirige a /login y vuelve a /estudiantes | RF03 | OK | |
| CP07 | Con sesión, abrir /login | Redirige al inicio | RF01 | OK | |
| CP08 | Pulsar Salir y abrir /estudiantes | Pide ingresar otra vez | RF01 | OK | |
| CP09 | Secretaría: registrar un estudiante | Se registra con aviso verde | RF04, RF03 | OK | |
| CP10 | Secretaría: abrir /docentes y /usuarios | 403 en ambas | RF03 | OK | |
| CP11 | Secretaría: ficha de estudiante | Sin botón Eliminar | RF07, RF03 | OK | |
| CP12 | Docente: abrir /estudiantes y una ficha | Lectura sin Registrar, Editar ni Eliminar | RF05, RF03 | OK | |
| CP13 | Docente: escribir /estudiantes/create | 403 | RF03 | OK | |
| CP14 | Admin: eliminar estudiante sin matrículas | Se elimina con aviso | RF07 | OK | |
| CP15 | Admin: crear usuario con clave de 3 caracteres | «al menos 8 caracteres» | RF02 | OK | |
| CP16 | Admin: crear usuario y entrar con él | Ingresa y ve solo lo de su rol | RF02 | OK | |
| CP17 | Admin: editar usuario sin escribir clave | Sigue entrando con clave anterior | RF02 | OK | |
| CP18 | Admin: cambiar su propio rol o eliminarse | Error «No puedes…» / sin botón Eliminar | RF02 | OK | |
| CP19 | route:list -v --path=estudiantes | RolMiddleware con roles de la matriz | RF03 | OK | |