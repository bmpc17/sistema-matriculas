# Pruebas del módulo Matrículas y Carga Académica (Guía 06)

Fecha: 13/12/2026 · Responsable: Bruno Manuel Pauccar Condori

| Caso | Resultado | Observación |
|------|-----------|-------------|
| CP01 | OK        | El listado `/matriculas` carga paginado (15 por página) y el filtro «Matrículas de hoy» muestra solo los registros de la fecha actual. |
| CP02 | OK        | Los filtros combinados por estado y docente tutor devuelven únicamente las matrículas coincidentes. |
| CP03 | OK        | La búsqueda por apellido o DNI filtra correctamente las matrículas del estudiante buscado. |
| CP04 | OK        | Al ingresar con `docente@colegio.test`, solo se listan sus matrículas asignadas; se ocultan el filtro de docente y el botón «+ Registrar matrícula». |
| CP05 | OK        | Al enviar el formulario vacío se muestran mensajes de validación en español en cada campo obligatorio. |
| CP06 | OK        | Al ingresar una fecha anterior a hoy se rechaza con «La fecha de matrícula no puede ser anterior a hoy.» (RN03). |
| CP07 | OK        | Al alterar con F12 el ID de un docente inactivo se rechaza con «El docente no existe o está inactivo y no puede recibir matrículas.» (RN04). |
| CP08 | OK        | Al registrar una matrícula válida redirige a su ficha con estado inicial «Pendiente» y datos completos. |
| CP09 | OK        | Al intentar matricular al mismo estudiante en el mismo año lectivo se bloquea con «El estudiante ya tiene una matrícula activa en este año lectivo.» (RN02). |
| CP10 | OK        | Al intentar matricular en un grado y sección sin cupos se rechaza con «El grado y sección seleccionados ya no cuentan con vacantes disponibles.» (RN02). |
| CP11 | OK        | Al anular una matrícula activa se libera tanto la vacante de la sección como al estudiante para una nueva matrícula. |
| CP12 | OK        | Al confirmar una matrícula pendiente cambia a «Confirmada» y habilita únicamente las opciones «Anular matrícula» y «Editar». |
| CP13 | OK        | Al anular una matrícula confirmada pasa a «Anulada» y desaparecen todos los botones de acción. |
| CP14 | OK        | Al intentar acceder por URL a `/matriculas/ID/edit` de una matrícula anulada redirige a la ficha con aviso de bloqueo (RN06). |
| CP15 | OK        | Al editar una matrícula activa sin modificar datos se guarda sin generar falso error de duplicidad (`whereKeyNot`). |
| CP16 | OK        | El docente puede confirmar o anular sus propias matrículas asignadas desde la ficha, sin visualizar el botón «Editar». |
| CP17 | OK        | Al intentar abrir `/matriculas/ID` de otro docente responde con error `403`: «Esta matrícula no pertenece a tu carga asignada.» (`MatriculaPolicy`). |
| CP18 | OK        | Al intentar abrir `/matriculas/create` como docente responde con error `403` mediante `RolMiddleware`. |
| CP19 | OK        | En `/grados-secciones`, el docente visualiza únicamente su nómina asignada e ignora el parámetro `?docente=2` en la URL. |
| CP20 | OK        | En `/grados-secciones`, Secretaría alterna entre docentes y años lectivos, visualiza vacantes libres y «+ Matricular aquí» precarga los datos en el formulario. |