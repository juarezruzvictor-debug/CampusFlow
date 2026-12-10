# Plan de CampusFlow

Equipo: Víctor Juárez · Diego Villabaso · Alberto González.

Historias de usuario (propuesta, no se aportó la ficha previa): H1 consultar tablero; H2 crear tarea; H3 cambiar estado; H4 editar/eliminar; H5 buscar/filtrar.


## Preparación
- [x] T01. Crear el proyecto y arrancarlo
  - Aceptación: La portada responde en http://localhost:8000.
  - Comprobado: HTTP 200; 1 pruebas Node correctas, sintaxis correcta.
- [x] T02. Organizar el código y configurar las skills
  - Aceptación: Existen src, tests y tres carpetas de skills.
  - Comprobado: HTTP 200; 1 pruebas Node correctas, sintaxis correcta.

## Datos
- [x] T03. Definir tareas de ejemplo y modelo (H1)
  - Aceptación: Se generan seis tareas ficticias, con tres estados válidos.
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T04. Guardar y recuperar las tareas (H1)
  - Aceptación: Guardar una lista y recuperarla devuelve la tarea nueva (prueba de persistencia simulada).
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.

## Funcionalidades
- [x] T05. Mostrar el tablero de trabajo (H1)
  - Aceptación: Se muestran las seis tareas en tres columnas.
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T06. Crear tareas con formulario (H2)
  - Aceptación: Una tarea con título y responsable aparece en Pendientes.
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T07. Cambiar el estado de una tarea (H3)
  - Aceptación: La tarea pasa a En curso y después a Hechas.
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T08. Editar y eliminar tareas (H4)
  - Aceptación: Se cambia el título y se elimina una tarea tras confirmar.
  - Comprobado: HTTP 200; 2 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T09. Buscar y filtrar tareas (H5)
  - Aceptación: La búsqueda y el selector de prioridad muestran solo coincidencias.
  - Comprobado: HTTP 200; 3 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.

## Diseño
- [x] T10. Añadir métricas y diseño responsive (H1)
  - Aceptación: Los contadores cuadran y existe una regla CSS específica para pantallas pequeñas.
  - Comprobado: HTTP 200; 3 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.
- [x] T11. Revisar accesibilidad y errores de entrada (H2)
  - Aceptación: El formulario tiene etiquetas, rechaza un título en blanco y recupera el foco al cerrar (DOM simulado).
  - Comprobado: HTTP 200; 3 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.

## Cierre
- [x] T12. Completar documentación y preparar la exposición
  - Aceptación: README, SKILLS, guion, diario y pruebas están presentes; la demo sigue funcionando.
  - Comprobado: HTTP 200; 3 pruebas Node correctas, sintaxis correcta; lógica de la interfaz comprobada en DOM simulado.

## Mejoras posteriores a la entrega inicial
- [x] T13. (H1, H5) Mejorar el tablero y facilitar la demostración
  - Aceptación: filtro por responsable combinable con prioridad, botón de reinicio con confirmación, aspecto más claro y pruebas de regresión correctas.
  - Comprobado: 3 pruebas Node, flujo DOM simulado con filtro combinado y reinicio, sintaxis y HTTP correctos; revisión visual pendiente.
- [x] T14. (H1) Crear una versión autónoma y actualizar la guía
  - Aceptación: el HTML autónomo contiene los mismos estilos y scripts que la versión de desarrollo, sin recursos externos; pruebas y comandos documentados.
  - Comprobado: npm run build, 4 pruebas Node (incluida igualdad de recursos del HTML), DOM simulado y sintaxis correctos; apertura visual real pendiente.

## Versión 2.0
- [x] T15. (H1, H5) Mostrar vencimientos y filtrar por fechas
  - Aceptación: las tareas vencidas y próximas aparecen etiquetadas y el filtro permite encontrarlas; las completadas no cuentan como vencidas.
  - Comprobado: 5 pruebas Node, DOM simulado con vencimiento y reinicio, sintaxis, build y HTTP correctos.
- [x] T16. (H1, H5) Añadir vista lista y carga de trabajo por integrante
  - Aceptación: el selector alterna vistas sin perder filtros y las métricas por integrante se actualizan con los cambios.
  - Comprobado: 6 pruebas Node, actualización del modelo, cambio de vista y filtros en DOM simulado; build, sintaxis y HTTP correctos.
- [x] T17. (H1) Renovar la interfaz y regenerar la demo autónoma
  - Aceptación: estilos adaptables, foco visible, recursos locales y documentación actualizada; build y pruebas sin errores.
  - Comprobado: 6 pruebas Node, DOM simulado, build, sintaxis y HTTP de portada y CSS correctos; revisión visual real pendiente.

## Versión 3.0
- [x] T18. (H1) Rediseñar la portada, navegación y tablero
  - Aceptación: navegación mediante enlaces a las secciones, tablero y tarjetas con nueva jerarquía, CSS adaptable y demo autónoma sin dependencias.
  - Comprobado: npm run build, 6 pruebas Node, flujos DOM simulados y npm run check correctos. Revisión visual pendiente.
- [x] T19. (H1) Incorporar modo claro y oscuro persistente
  - Aceptación: el botón alterna el tema, conserva las tareas, guarda la preferencia y comunica el estado con aria-pressed.
  - Comprobado: cambio de tema, persistencia y conservación de tarjetas en DOM simulado; 6 pruebas Node, build y sintaxis correctos.
- [x] T20. (H5) Mejorar el control de filtros y cerrar la versión
  - Aceptación: el contador cambia con los filtros y Limpiar filtros restaura todas las tareas sin borrar datos; README y exposición actualizados.
  - Comprobado: contador 2 de 6 y restauración 6 de 6 en DOM simulado; 6 pruebas Node, build y sintaxis correctos; portada y CSS HTTP 200. Revisión visual real pendiente.
