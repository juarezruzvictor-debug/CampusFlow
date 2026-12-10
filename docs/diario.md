# Diario de desarrollo

Trabajo individual de Víctor Juárez Ruz con asistencia de Codex. Entradas ordenadas por tarea de la sesión de desarrollo. Las validaciones visuales personales quedan en la lista manual.

## T1 · arrancar la portada en PHP
Servidor PHP iniciado con public como raíz y escape HTML verificado. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T2 · crear el esquema y la conexión PDO
El esquema adaptado para pruebas creó cinco tablas y rechazó una asociación sin línea ni parada. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T3 · cargar los trayectos y avisos ficticios
La semilla produjo dos sentidos de L1, cuatro paradas y tres avisos. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T4 · seleccionar línea, sentido y parada
La combinación L1–Estación–Plaza Mayor fue válida y se rechazaron dos trayectos incoherentes. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T5 · consultar incidencias recientes por trayecto
La consulta excluyó el aviso de 130 minutos y devolvió primero el retraso de 12 minutos. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T6 · registrar viajeros con validación en servidor
Se probaron registro, correo duplicado, tres errores de campo, hash, rol y token CSRF. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T7 · identificar viajeros mediante sesión
Se probó el acceso correcto e incorrecto y la denegación de privilegios administrativos al viajero. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T8 · publicar retrasos y cancelaciones
Se probaron 1, 180, 0 y 181 minutos, cancelación con NULL y parada ajena. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T9 · retirar únicamente los avisos propios
La retirada ajena falló, la del propietario tuvo éxito y el segundo intento no alteró el estado. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T10 · administrar líneas, sentidos y paradas
Se creó una línea, se rechazó un duplicado, se vinculó una parada y se comprobó la desactivación. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T11 · moderar avisos con el rol administrador
Se denegó la moderación al viajero y el aviso retirado por administración desapareció de la consulta. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.

## T12 · preparar exposición y validar los recorridos de la práctica
Se importaron esquema y semilla en MariaDB, se recorrieron 15 casos de página con CGI y se generaron una presentación de ocho diapositivas y el vídeo de respaldo. La comprobación visual en el navegador del aula sigue pendiente. Se repitieron las pruebas acumuladas y el análisis de sintaxis PHP.
