# Bus a Tiempo · Guía del agente
## Proyecto, usuarios y límites
Construye la primera versión de la ficha de traspaso de Itinerario para la empleabilidad. El visitante consulta incidencias de un trayecto. Un usuario registrado publica y retira sus avisos. El administrador mantiene el catálogo y modera. Los ejemplos son ficticios. Quedan fuera GPS, seguimiento en mapa, horarios oficiales, billetes, recomendaciones de rutas, chat, notificaciones, app nativa y varios operadores.
## Tecnologías
Objetivo: PHP 8.3, MySQL 8.0, PDO preparado, sesiones PHP, HTML5, CSS3 y JavaScript ES2022. Git 2.x y VS Code. Sin framework, Composer ni npm.
## Datos
users(id,name,email único,password_hash,role,created_at); lines(id,code,name,direction,active); stops(id,code único,name); line_stops(line_id,stop_id,stop_order); reports(id,user_id,line_id,stop_id,type,delay_minutes,description,created_at,status). Un registro de línea por sentido. Clave compuesta desde reports hacia line_stops. Fechas del servidor en UTC. Retraso 1–180, cancelación sin minutos. Retirar mediante estado, desactivar líneas para conservar el historial.
## Estructura
public/ contiene las páginas, admin/ y assets/{css,js,img}/. src/ contiene conexión, validación y permisos; templates/ los elementos comunes; config/ el ejemplo público y configuración privada; database/ esquema y semilla; tests/ pruebas repetibles y manuales. Usar public/ como raíz HTTP.
## Diseño
Móvil primero, Arial 16 px. Cabecera y botones #16324F, texto #1F2937 sobre #F5F7FA. Filtros antes de resultados, tarjetas con texto, hora y procedencia. Controles de 44 px, etiquetas, foco y errores junto al campo. Revisar a 360 px y con teclado.
## Normas y prohibiciones
Código en inglés, interfaz y comentarios en español. camelCase, tablas plurales, campos snake_case, archivos en minúsculas con guion y cuatro espacios. Rama feature/ por tarea y commit tipo: acción. Revisar antes de integrar, mantener README al día. No almacenar claves originales ni versionar config/database.php. Usar password_hash/verify, escapar con htmlspecialchars, validar en servidor, POST con CSRF y permisos para cambios. No concatenar entradas en SQL ni confiar en JS. Nunca mostrar autor ni presentar el aviso como oficial. No instalar librerías ni cambiar tecnologías sin permiso.
## Comandos
Desde la raíz: php -v, php -m, php -S localhost:8000 -t public y php tests/run.php. En MySQL importar database/schema.sql y database/seed.sql como indica README. No hay compilación. Repetir el lint PHP y las pruebas tras cada tarea.
## Ciclo y definición de terminado
1. Lee plan.md y trabaja solo en la primera casilla abierta.
2. Antes de programar explica en dos o tres frases qué harás y qué archivos tocarás.
3. Arranca la app, ejecuta las pruebas y verifica su criterio.
4. Vuelve a ejecutar toda la batería para detectar regresiones.
5. Solo si pasa, marca la tarea y añade debajo la evidencia concreta.
6. Revisa cambios y crea un commit por tarea siguiendo las normas.
7. Tras tres intentos sin resolver un fallo, detente, deja la casilla abierta y explica qué ocurre.
8. Pregunta si necesitas una decisión fuera de este documento y del plan.
9. No añadas dependencias ni cambies tecnologías sin permiso.
La aceptación incluye caso válido e inválido, permisos, errores legibles y prueba en móvil/ordenador cuando proceda. Distingue comprobaciones automáticas y manuales pendientes.
## Skills
Usa skills/datos/SKILL.md en T2–T5 y T8–T11, skills/permisos/SKILL.md en T6–T11 y skills/interfaz/SKILL.md en pantallas y cierre.
Si el entorno bloquea el retorno TCP, arranca PHP y prueba las páginas mediante CGI con un directorio de sesión compartido. Documenta por separado la revisión visual pendiente.
