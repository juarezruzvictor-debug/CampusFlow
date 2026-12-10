# CampusFlow · Práctica 3: Desarrollando el proyecto con IA

**Equipo:** Víctor Juárez · Diego Villabaso · Alberto González

CampusFlow es un tablero para organizar entregas de clase. Incluye seis tareas ficticias, altas, edición, borrado, cambios de estado, filtros, métricas y guardado local. No requiere internet ni dependencias.

## Ejecutar (Windows / macOS / Linux)
1. Instala Node.js 22 si no lo tienes. Descomprime el ZIP y abre la carpeta CampusFlow en VS Code.
2. Abre Terminal → Nueva terminal. Ejecuta `node --version`, después `npm start`.
3. Abre **http://localhost:8000** en Chrome. Para detenerlo, pulsa Ctrl+C.

Si PowerShell bloquea `npm.ps1`, usa `npm.cmd start` o abre una terminal CMD. También puedes abrir `index.html` directamente en Chrome, pero el guardado local en URL de archivo depende del navegador; para la exposición usa el servidor.

## Comprobar
`npm test` ejecuta las pruebas automáticas; `npm run check` comprueba la sintaxis. Si PowerShell bloquea npm, usa `npm.cmd test` y `npm.cmd run check`. `git log --oneline` muestra los commits. El ZIP conserva `.git`; si tu descompresor no extrae carpetas ocultas, usa otro o extrae todo con el Explorador.

## Demo
1. Ver las seis tareas y el progreso (H1).
2. Crear «Preparar entrega final», responsable Diego, prioridad alta (H2).
3. Pulsar Avanzar dos veces y comprobar el progreso (H3).
4. Editar y buscar la tarea, luego eliminarla (H4–H5).
5. Recargar para comprobar la persistencia. Para reiniciar los ejemplos, borra la clave `campusflow.tasks.v1` en las herramientas de desarrollador → Application → Local Storage.

## Entrega
AGENTS.md, plan.md, SKILLS.md, código, pruebas, diario y guion de 15 minutos. El historial Git es real y local, creado por el agente durante esta ejecución. Para entregar un repositorio remoto, cread uno vacío en GitHub y ejecutad `git remote add origin URL_DEL_REPOSITORIO` y `git push -u origin main` (sustituid la URL). No se ha publicado ni verificado una revisión humana. Chromium del entorno bloqueó la navegación; se verificaron HTTP, sintaxis y lógica con DOM simulado. Falta comprobar la apariencia y el funcionamiento en un Chrome real, incluida la recarga y Escape.

**Importante:** no se facilitó la ficha previa. Este tema, historias y tecnologías son una propuesta; el equipo debe cotejarlos con la ficha real. Las tres skills fueron preparadas por el agente para revisión/adopción del equipo. No se ha realizado la exposición ni una grabación humana de respaldo.
