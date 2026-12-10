# Exposición de equipo · 15 minutos
**Víctor Juárez, Diego Villabaso y Alberto González · 2.º DAW**

## 0:00–2:00 · El proyecto
«Estoy en Plaza Mayor y el autobús no llega. ¿Nadie ha avisado, hay retraso o se ha cancelado una salida? Esa es la pregunta que resuelve Bus a Tiempo». Presenta al visitante, al viajero registrado y al administrador. Enseña un aviso con su hora y procedencia. Explica que una espera comunicada por otra persona es orientativa.
## 2:00–5:00 · Cómo se dirigió al agente
Abre AGENTS.md. Enseña cómo la ficha se convierte en reglas concretas: solo dos horas, minutos entre 1 y 180, línea y parada asociadas. Explica por qué el servidor valida aunque el formulario tenga límites. Enseña la regla añadida tras el problema de la comprobación local y qué cubre la prueba CGI.
## 5:00–8:00 · Plan y proceso
Abre plan.md y git log --reverse --oneline. Señala las veinte tareas y sus comprobaciones. Ejemplo resuelto a la primera: en T5 había tres avisos precargados y solo dos eran recientes. Contratiempo real: la primera prueba CGI de registro devolvía 403. El directorio temporal contenía un carácter que truncaba la ruta de sesiones. Se usó un directorio temporal compartido por todas las páginas y volvió a funcionar el registro y el acceso a administración. El fallo era del banco de pruebas.
## 8:00–10:00 · Skills
En SKILLS.md enseña una fila y su fichero SKILL.md. Datos: par línea/parada; permisos: no retirar un aviso ajeno; interfaz: mostrar «No hay avisos recientes» en Mirador. Enseña una prueba concreta de tests/cases y ejecuta php tests/run.php.
## 10:00–15:00 · Demo
- **10:00.** Arranca desde la terminal con php -S localhost:8000 -t public. Selecciona L1 → Estación → Plaza Mayor. Explica la hora y la ordenación. Cambia a L2 → Mirador → Mirador para mostrar el estado vacío.
- **11:00.** Entra con una cuenta ficticia. Publica «Retraso de prueba en la plaza» con 17 minutos. Aparece en su parada. Enseña Mis avisos y retíralo.
- **13:00.** Abre la cuenta de administración preparada en otro perfil de navegador. Enseña cómo se edita una línea o se añade una parada y cómo se retira un aviso incorrecto.
- **14:30.** Cierra explicando que la falta de avisos no garantiza puntualidad. Si falla el equipo, reproduce respaldo.mp4 y señala el resultado de cada recorrido.
## Si el profesor señala el código
**¿Dónde se ocultan los avisos antiguos?** recentReports() en src/reports.php calcula el límite de dos horas y filtra por parada, línea y estado.
**¿Quién decide quién puede borrar?** removeOwnReport() incluye el identificador de usuario en la propia actualización. La moderación tiene otro controlador y exige el rol admin.
**¿Qué impide que alguien invente una parada?** validRoute() verifica el par y la clave foránea compuesta lo protege también en la base.
**¿La cancelación cuenta como cero minutos?** Se guarda con NULL: el campo solo describe retrasos.

**Reparto:** Víctor abre y explica AGENTS.md (0–5). Diego muestra el plan, el historial y las skills (5–10). Alberto comparte la pantalla y ejecuta la demostración (10–15).
