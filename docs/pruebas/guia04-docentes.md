# Pruebas del módulo Docentes (Guía 04)

Fecha: 03/12/2026 · Responsable: Bruno Manuel Pauccar Condori

| Caso | Acción / Descripción | Resultado esperado | RF / RN | Resultado | Observación |
|------|----------------------|--------------------|---------|-----------|-------------|
| CP01 | Abrir /docentes | Activos con etiqueta verde y n.° de matrículas | RF08 | OK | |
| CP02 | Filtro Inactivos / Todos | Filtra inactivos y total general | RF09 | OK | |
| CP03 | Especialidad + letra en búsqueda | Solo esa especialidad | RF08 | OK | |
| CP04 | Guardar formulario vacío | Errores en español; cuenta opcional | RF08 | OK | |
| CP05 | Código de plaza de 3 dígitos | «de 4 a 6 dígitos» | RF08 | OK | |
| CP06 | DNI o código existentes | Mensaje de duplicado | RN01 | OK | |
| CP07 | Con F12, cambiar opción a valor inválido | «Seleccione una especialidad de la lista» | RF08 | OK | |
| CP08 | Registrar con cuenta docente2 | Aviso verde; sube total activos | RF08 | OK | |
| CP09 | Abrir selector de cuentas al registrar otro | docente2 ya no aparece | RF08 | OK | |
| CP10 | Editar solo la especialidad | Sin falsos duplicados | RF08 | OK | |
| CP11 | Editar con código de otro docente | «ya está registrado» | RN01 | OK | |
| CP12 | Desactivar docente con matrículas | Aviso con matrículas por reasignar; Inactivo | RF09 | OK | |
| CP13 | Activar docente de nuevo | Activo | RF09 | OK | |
| CP14 | route:list --path=docentes | Sin ruta DELETE | RF09 | OK | |