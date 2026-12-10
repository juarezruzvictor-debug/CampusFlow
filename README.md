# CampusFlow · Práctica 3: Desarrollando el proyecto con IA

**Equipo:** Víctor Juárez · Diego Villabaso · Alberto González

CampusFlow es un tablero para organizar entregas de clase. Incluye seis tareas ficticias, altas, edición, borrado, cambios de estado, filtros por responsable y prioridad, reinicio de demo, métricas, vista lista, carga de trabajo por integrante, avisos de vencimiento, filtro de fechas y guardado local. No requiere internet ni dependencias.

## Abrir directamente (sin instalar nada)

Extrae todo el ZIP y abre `ABRIR-CAMPUSFLOW.html` en Chrome o Brave. Es una copia autónoma con CSS y JavaScript incluidos. Si haces cambios en el código original, ejecuta `npm run build` para regenerarla. Para probar persistencia con garantía de un origen estable y exponer, usa el servidor local de abajo.

## Ejecutar (Windows / macOS / Linux)
1. Instala Node.js 22 si no lo tienes. Descomprime el ZIP y abre la carpeta CampusFlow en VS Code.
2. Abre Terminal → Nueva terminal. Ejecuta `node --version`, después `npm start`.
3. Abre **http://localhost:8000** en Chrome. Para detenerlo, pulsa Ctrl+C.

Si PowerShell bloquea `npm.ps1`, usa `npm.cmd start` o abre una terminal CMD. También puedes abrir `index.html` directamente en Chrome, pero el guardado local en URL de archivo depende del navegador; para la exposición usa el servidor.

## Comprobar
`npm test` ejecuta las pruebas automáticas; `npm run check` comprueba la sintaxis y `npm run build` genera el HTML autónomo. Si PowerShell bloquea npm, usa `npm.cmd test` y `npm.cmd run check`. `git log --oneline` muestra los commits. El ZIP conserva `.git`; si tu descompresor no extrae carpetas ocultas, usa otro o extrae todo con el Explorador.

## Demo
1. Ver las seis tareas y el progreso (H1).
2. Crear «Preparar entrega final», responsable Diego, prioridad alta (H2).
3. Pulsar Avanzar dos veces y comprobar el progreso (H3).
4. Editar y buscar la tarea, luego eliminarla (H4–H5).
5. Recargar para comprobar la persistencia. Para reiniciar los ejemplos, pulsa **Reiniciar demo** y confirma. Puedes filtrar también por responsable.

## Novedades 2.0
Alterna entre Tablero y Lista con los botones del panel. Usa Todas las fechas para encontrar tareas vencidas o próximas (hasta tres días). La carga de trabajo muestra cuántas tareas tiene cada integrante y cuántas ha terminado; no cambia con los filtros. Los cambios se guardan en localStorage, no se sincronizan entre ordenadores.

## Entrega
AGENTS.md, plan.md, SKILLS.md, código, pruebas, diario y guion de 15 minutos. El historial Git es real y local, creado por el agente durante esta ejecución. Para entregar un repositorio remoto, cread uno vacío en GitHub y ejecutad `git remote add origin URL_DEL_REPOSITORIO` y `git push -u origin main` (sustituid la URL). No se ha publicado ni verificado una revisión humana. Chromium del entorno bloqueó la navegación; se verificaron HTTP, sintaxis y lógica con DOM simulado. Falta comprobar la apariencia y el funcionamiento en un Chrome real, incluida la recarga y Escape.

**Importante:** no se facilitó la ficha previa. Este tema, historias y tecnologías son una propuesta; el equipo debe cotejarlos con la ficha real. Las tres skills fueron preparadas por el agente para revisión/adopción del equipo. No se ha realizado la exposición ni una grabación humana de respaldo.

## Novedades 3.0
- Portada renovada y navegación a Resumen, Tablero y Equipo.
- Tema claro/oscuro mediante el botón superior; preferencia almacenada localmente si el navegador lo permite.
- Contador de resultados y botón Limpiar filtros, que no borra ninguna tarea.
- Diseño adaptable y recursos totalmente locales. No hay cuentas ni sincronización entre equipos.
- 20 tareas y 20 commits locales; 6 pruebas Node y pruebas adicionales de flujos en DOM simulado.
