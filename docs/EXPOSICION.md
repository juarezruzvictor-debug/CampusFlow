# CampusFlow · Guion de exposición (15 minutos)

**Víctor Juárez · Diego Villabaso · Alberto González**

## Víctor · 0:00–5:00 (proyecto y AGENTS.md)
**0–2 min.** «CampusFlow nace para resolver un problema habitual en los trabajos en grupo: no saber quién hace cada tarea ni cuánto falta para terminar. Es un tablero Kanban, parecido a Trello. Tiene tres estados: Pendientes, En curso y Hechas. Cada tarea tiene responsable, prioridad y fecha límite. Podemos ver el progreso del equipo. Es una demo local; no es una plataforma multiusuario ni usa IA dentro de la aplicación. La IA nos ayuda a desarrollarla.»

**2–5 min.** Abre AGENTS.md. «Este archivo es el manual que sigue el agente. Contiene las tecnologías, modelo de datos, estructura, diseño y límites. Las nueve reglas obligan a trabajar de una en una, explicar qué se va a hacer, comprobar cada cambio, repetir las pruebas, marcar la tarea, hacer un commit, detenerse si no se resuelve en tres intentos, preguntar cuando falten decisiones y no instalar dependencias sin permiso. Se añadió una regla para registrar honestamente el bloqueo del navegador y usar pruebas simuladas sin confundirlas con una revisión visual.» Señala los comandos `npm start`, `npm test` y `npm run check`.

## Diego · 5:00–10:00 (plan, proceso y skills)
**5–8 min.** Abre plan.md y luego ejecuta `git log --oneline`. «Hay 20 tareas, desde crear la estructura hasta el HTML autónomo. Cada una tiene criterio de aceptación, comprobación y commit. Por ejemplo, T06 crea una tarea y verifica que aparece en Pendientes. En T08 falló el analizador de la prueba simulada: no reconocía etiquetas h2; se corrigió para admitir números. También hubo un bloqueo del navegador, registrado en el diario. Tras el problema de abrir archivos desde el ZIP se añadió una versión autónoma, T14, con todos los recursos integrados.» No atribuyas a los compañeros pruebas que hizo el agente; explica qué habéis comprobado vosotros realmente.

**8–10 min.** Abre SKILLS.md. «Una skill es una instrucción especializada. Usamos tres propuestas propias: pruebas, accesibilidad y diseño. La primera orientó la prueba de creación, filtro y cambio de estado; la segunda pide etiquetas y foco visible; la tercera mantiene la paleta y las tarjetas adaptables. En T13 comprobamos que combinar prioridad alta con Diego muestra una tarea y que reiniciar vuelve a seis. El equipo debe revisar y adoptar las skills.»

## Alberto · 10:00–15:00 (demostración)
**10–11 min.** En VS Code, terminal: `npm start`. Abre `http://localhost:8000`. Pulsa Reiniciar demo y confirma. Hay seis tareas, dos completadas y 33 % de progreso. H1: consultar tablero.

**11–12:30 min.** H2: pulsa Nueva tarea. Título «Preparar entrega final», descripción «Revisar el proyecto», responsable Diego, prioridad Alta. Guarda. Aparece en Pendientes; el total es siete.

**12:30–13:30 min.** H3: pulsa Avanzar dos veces en esa tarjeta. Pasa a En curso y después Hechas. El progreso aumenta hasta 43 % (3 de 7).

**13:30–14:30 min.** H4/H5: edita con el lápiz, filtra por Diego y prioridad alta, busca «Preparar entrega», recarga la página para mostrar los cambios guardados y elimina la tarea con la X tras confirmar. Quita los filtros. Reinicia la demo si procede.

**14:30–15 min.** «La app usa HTML, CSS y JavaScript, con un servidor local Node sin dependencias. Los datos se guardan en localStorage. La IA ha generado el código guiada por instrucciones y criterios; las pruebas ayudan a detectar fallos. El siguiente paso sería un servidor de datos y cuentas para sincronizar entre compañeros.»

## Preguntas del profesor
- ¿Dónde están los datos? `src/model.js` contiene `seed`; `src/app.js` contiene `Store.load` y `Store.save`.
- ¿Dónde se crea una tarea? `src/app.js`, evento submit del formulario.
- ¿Dónde cambia el estado? `src/app.js`, función `card`, botón Avanzar.
- ¿Dónde se filtra? `src/model.js`, `filter`, y `src/app.js`, `render` (responsable).
- ¿Cómo se calcula el progreso? `updateMetrics`: completadas / total × 100.
- ¿Qué hace build.js? Integra estilos y scripts en un único HTML que se abre sin servidor.
- ¿Es IA dentro de la app? No. La IA se emplea para construirla, no para gestionar las tareas.
- ¿Qué hace Git? Guarda un historial de versiones y cambios; hay un commit por tarea.

## Antes de exponer
Revisad juntos el proyecto y practicad la demo. Cotejad la ficha previa (no facilitada al agente), revisad y adoptad una skill, comprobad el aspecto real y la persistencia, grabad un respaldo y subid el repositorio a GitHub. Este guion propone el reparto; no acredita una presentación realizada ni revisión humana.

## Novedades 2.0 para enseñar en la demo
- Mostrar la carga de trabajo por integrante antes y después de completar una tarea.
- Alternar entre Tablero y Lista y filtrar por Vencidas o Próximas.
- Para mostrar una vencida, crear una tarea con fecha anterior a hoy, filtrar y completarla: ya no cuenta como vencida.
- Explicar que los datos siguen siendo locales, no compartidos en tiempo real.
- Las pruebas automáticas verifican fechas, carga de trabajo, filtros y alternancia de vista mediante DOM simulado. No sustituyen la comprobación en Chrome.

## Novedades 3.0
En el minuto 10, Alberto puede señalar el nuevo menú, cambiar a modo oscuro y volver a claro. En el minuto 13, al aplicar filtros, señalar el contador de resultados y pulsar Limpiar filtros para recuperar todas las tarjetas sin borrar datos. Víctor puede explicar las variables CSS y Diego mostrar los commits T18–T20. Conservad el reparto original de 15 minutos. La revisión visual y las verificaciones humanas siguen pendientes.
