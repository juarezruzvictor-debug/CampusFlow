# AGENTS.md · CampusFlow

Equipo: Víctor Juárez · Diego Villabaso · Alberto González · Itinerario para la empleabilidad, práctica 3.

## 1–2. Proyecto y usuarios
CampusFlow ayuda a equipos de estudiantes a organizar entregas y ver su avance. Es una propuesta independiente: no se facilitó la ficha de traspaso anterior. Cada estudiante puede consultar, crear, editar, mover y eliminar tareas en una demo local.

## 4. Fuera de alcance
No hay autenticación, servidor de datos, sincronización entre equipos, correo ni IA dentro de la aplicación. La IA interviene en el desarrollo. Los datos se guardan en el navegador.

## 5. Tecnologías y versiones
HTML5, CSS3 y JavaScript ES2022; Node.js 22 (sin paquetes externos); Git 2.x; navegador moderno. No requiere instalar bibliotecas. El servidor local usa módulos nativos de Node.

## 6. Modelo de datos
`Task`: `id` (cadena única), `title` (1–80 caracteres), `description` (máx. 240), `owner` (Víctor, Diego o Alberto), `priority` (alta, media, baja), `status` (todo, doing, done), `due` (fecha ISO o vacía). Lista JSON bajo `campusflow.tasks.v1` en localStorage. Ejemplos ficticios.

## 7. Estructura
- `ABRIR-CAMPUSFLOW.html`: demo autónoma generada por `build.js`; `index.html`: interfaz; `src/styles.css`: diseño; `src/model.js`: lógica pura; `src/app.js`: DOM y persistencia.
- `server.js`: servidor; `tests/`: pruebas; `skills/`: instrucciones reutilizables; `docs/`: guion y diario.
- Archivos obligatorios en la raíz: AGENTS.md, plan.md, SKILLS.md y README.md.

## 8. Diseño visual
Azul noche #14243c, fondo #f2f5fb, blanco #ffffff, índigo #5045d9 y verde #137b60. Tipografía Segoe UI/sistema. Tarjetas, columnas de estado, métricas, vista lista, carga de trabajo por integrante, etiquetas de vencimiento y diseño adaptable. Los vencimientos usan fechas locales y excluyen tareas completadas. Etiquetas visibles, foco claro y sin depender solo del color.

## 9. Código y commits
Nombres claros, funciones pequeñas, comentarios en español cuando aporten contexto. Usar `textContent` para texto introducido por usuarios. Un commit por tarea: `feat(Txx): descripción` o `docs(Txx): descripción`. No atribuir commits del agente a integrantes humanos.

## 10. Comandos
- Instalar: `node --version` (Node 22; no hay dependencias).
- Arrancar: `npm start` → http://localhost:8000
- Pruebas: `npm test` (Node test runner).
- Compilar demo autónoma: `npm run build`.
- Comprobación estática: `npm run check` (sin compilación, app estática).
- Historial: `git log --oneline`.

## 11. Prohibido
No introducir datos reales, secretos, dependencias sin autorización, HTML inseguro con texto de usuario ni afirmar revisiones humanas inexistentes. No modificar tareas ajenas al objetivo actual.

## 12. Definición de terminado
Criterio de aceptación verificado, servidor operativo, pruebas y revisión estática correctas, regresión pasada, evidencia en plan.md, y commit propio. La validación humana y publicación del repositorio se hacen aparte.

## Reglas de trabajo del agente
1. Leer plan.md y trabajar solo en la primera tarea sin marcar.
2. Antes de programar, explicar en 2–3 frases qué se hará y qué archivos se tocarán.
3. Al terminar, arrancar con `npm start`, ejecutar `npm test` y `npm run check`, y verificar el criterio.
4. Volver a ejecutar todas las pruebas existentes para detectar regresiones.
5. Solo si pasan, marcar la tarea y añadir una línea con lo comprobado.
6. Crear un commit por tarea.
7. Si algo falla y no se resuelve en tres intentos, detenerse, no marcar y explicar.
8. Si algo no consta aquí o en plan.md, preguntar antes de decidirlo.
9. No instalar dependencias ni cambiar tecnologías sin permiso.

## Incidencia y regla añadida
Si el navegador gestionado impide navegar (ERR_BLOCKED_BY_ADMINISTRATOR), no eludir la política: comprobar HTTP y lógica en DOM simulado, registrar que falta revisión visual y que el equipo debe completar la demo real.

## Skills
Leer `skills/pruebas/SKILL.md` al añadir lógica o pruebas; `skills/accesibilidad/SKILL.md` al editar interfaz y formularios; `skills/diseno/SKILL.md` al crear tablero, tarjetas o métricas. Son propuestas propias generadas para revisión del equipo.

## Diseño 3.0
Mantener la nueva identidad con azul noche, violeta, lavanda y superficies neutras. Priorizar el tablero y colocar la carga de trabajo debajo; los enlaces de navegación llevan a secciones reales. Usar SVG local y variables CSS sin dependencias.
El tema alternativo debe conservar contraste legible y foco visible; almacenar la preferencia bajo una clave distinta de las tareas. Limpiar filtros no modifica los datos, y el contador solo refleja las tarjetas visibles.
