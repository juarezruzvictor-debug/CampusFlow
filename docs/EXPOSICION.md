# CampusFlow · Guion de 15 minutos

Víctor Juárez · Diego Villabaso · Alberto González

## 0:00–2:00 · Víctor — El proyecto
«Nos centramos en organizar el trabajo de un equipo de estudiantes. CampusFlow reúne tareas y responsables en un tablero. Podemos consultar qué falta, crear tareas y moverlas hasta completarlas. Los datos son ficticios y se guardan en el navegador; no se necesita cuenta ni servidor de base de datos.» Mostrad la portada.

## 2:00–5:00 · Diego — AGENTS.md
«El AGENTS.md fija el proyecto, datos, tecnologías, estructura, diseño y límites. Incluye nueve reglas: trabajar una tarea, explicar los cambios, comprobar, volver a probar, marcar, hacer commit, detenerse tras tres intentos, consultar dudas y no cambiar dependencias. Usamos Node sin paquetes externos para que sea fácil arrancarlo. No afirmamos haber seguido sesiones humanas que no se han realizado.» Mostrad AGENTS.md y los comandos.

## 5:00–8:00 · Alberto — Plan y proceso
«El plan tiene doce tareas, divididas en preparación, datos, funcionalidades, diseño y cierre. Las casillas se marcaron tras ejecutar las pruebas, el servidor y las comprobaciones en DOM simulado. Una tarea comprobable es crear una tarjeta: se crea, aparece en el DOM simulado y queda guardada en almacenamiento simulado. El diario registra lo ocurrido; Chromium bloqueó la navegación local; por ello se utilizó una prueba DOM simulada y queda pendiente la revisión real en Chrome.» Mostrad `git log --oneline` y `plan.md`. No atribuyáis verificaciones del agente a personas.

## 8:00–10:00 · Alberto — Skills
«Hay tres skills: pruebas, accesibilidad y diseño. Por ejemplo, la de accesibilidad pide etiquetas y navegación con teclado; se comprobó el título en blanco y el regreso del foco simulado; Escape real queda pendiente. La de diseño pide revisar a 390 píxeles; queda pendiente la comprobación visual, y la de pruebas comprueba búsqueda y datos.» Mostrad SKILLS.md y una carpeta skill.

## 10:00–15:00 · Los tres — Demo
- 10:00–11:30, Víctor: ejecutar `npm start`, abrir localhost:8000, explicar métricas y las seis tareas.
- 11:30–13:00, Diego: crear una tarea, cambiar dos veces su estado, mostrar cómo avanza la métrica.
- 13:00–15:00, Alberto: editar, filtrar, recargar y eliminar; cerrar con `npm test`.

## Preguntas del profesor
**¿Dónde se guardan las tareas?** `src/app.js`, objeto Store (localStorage).
**¿Cómo se filtran?** `src/model.js`, función filter, llamada por render en app.js.
**¿Dónde se cambia el estado?** `card` en app.js, botón Avanzar.
**¿Dónde está el diseño responsive?** Media queries al final de styles.css.
**¿Dónde se revisan las pruebas?** tests/model.test.js y tests/start.test.js.
**¿Es multiusuario real?** No, es una demo local; cada navegador guarda sus propios datos.

Antes de la presentación: los tres deben revisar el código y realizar la demo real, acordar roles, cotejar la ficha previa y grabar un respaldo. Los tiempos y reparto son sugeridos, no evidencias de que se haya expuesto.
