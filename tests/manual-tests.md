# Comprobación y recorrido manual
Validación ejecutada en Windows con PHP 8.2.12 de XAMPP. El esquema y la semilla originales se importaron en una instancia aislada de MariaDB 10.4.32 en modo bootstrap. La aplicación está escrita para PHP 8.3 y MySQL 8.0. Las pruebas PHP y CGI usaron una base SQLite temporal con el esquema adaptado exclusivamente para pruebas. El proceso de servidor PHP se inició en cada tarea. El entorno bloqueó las conexiones TCP locales, por lo que las páginas se verificaron por CGI.
| Caso | Acción | Resultado comprobado |
|---|---|---|
| H1/H2 | Consultar L1, Estación, Plaza Mayor | CGI devuelve dos tarjetas; aparece el retraso de 12 min y se excluye el aviso de 130 min. |
| Estado vacío | Consultar L2, Mirador, Mirador | CGI devuelve «No hay avisos recientes». |
| Validación de ruta | Enviar una parada ajena | La función pública rechaza el par; la publicación también. |
| Registro e inicio | Crear cuenta, repetir correo y entrar | Registro válido, error de duplicado y sesión reconocida por CGI. |
| CSRF y permisos | Publicar sin token y visitar /admin/ como viajero | Ambas peticiones devuelven 403. El invitado es enviado al login. |
| Publicación | Enviar 0, 1, 17, 180 y 181 min | Se rechazan 0 y 181. Los otros valores son válidos. CGI muestra el nuevo aviso de 17 min. |
| Cancelación | Enviar cancelación incluso con minutos residuales | El valor guardado para minutos es NULL. |
| Propiedad | Retirar aviso propio y probar con otra identidad | Solo la retirada del propietario cambia el estado. |
| Administración | Crear línea, asociar parada y desactivar la línea | Deja de aparecer como trayecto válido. |
| Moderación | Retirar otro aviso desde /admin/reports.php | Desaparece del listado de la parada. |
## Prueba visual en el equipo de clase
1. Con la web abierta, usa Tab desde el inicio. Comprueba el enlace para saltar al contenido, el indicador de foco y el acceso a los filtros.
2. Pon el navegador a 360 px y después a ancho de escritorio. Comprueba que se leen los campos, tarjetas y errores sin desplazamiento lateral.
3. Recorre el guion con el ratón y con teclado. Repite el acceso con PHP 8.3 y MySQL 8.0 del aula.
Estado: los puntos de revisión visual y las versiones exactas del aula quedan pendientes. No se atribuye al alumno una revisión manual que no haya realizado.
