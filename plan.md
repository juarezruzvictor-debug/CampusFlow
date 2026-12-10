# Plan de desarrollo · Bus a Tiempo

## Preparación

- [x] T1. Arrancar la portada PHP y servir únicamente public/
  - Aceptación. Portada válida y servidor iniciado.
  - Comprobado. Servidor PHP iniciado con public como raíz y escape HTML verificado.

## Datos

- [x] T2. Crear el esquema relacional y las restricciones de integridad
  - Aceptación. Cinco tablas y relación compuesta de trayecto.
  - Comprobado. El esquema adaptado para pruebas creó cinco tablas y rechazó una asociación sin línea ni parada.

- [x] T3. Cargar líneas, paradas y avisos ficticios
  - Aceptación. Dos sentidos, varias paradas y avisos de prueba vigentes y antiguos.
  - Comprobado. La semilla produjo dos sentidos de L1, cuatro paradas y tres avisos.

## Funciones del viajero

- [x] T4. H1 · Seleccionar línea, sentido y parada
  - Aceptación. El viajero elige una combinación válida; una parada ajena no produce resultados.
  - Comprobado. La combinación L1–Estación–Plaza Mayor fue válida y se rechazaron dos trayectos incoherentes.

- [x] T5. H2 · Consultar incidencias recientes con hora y retraso
  - Aceptación. Orden descendente, ventana de dos horas, estado vacío y fuente visible.
  - Comprobado. La consulta excluyó el aviso de 130 minutos y devolvió primero el retraso de 12 minutos.

- [x] T6. H3 · Registrar cuentas y validar los datos
  - Aceptación. Correo único, contraseña con hash y rol inicial user.
  - Comprobado. Se probaron registro, correo duplicado, tres errores de campo, hash, rol y token CSRF.

- [x] T7. H3 · Iniciar y cerrar sesión según el rol
  - Aceptación. Sesión renovada al entrar y cerrada por POST con CSRF.
  - Comprobado. Se probó el acceso correcto e incorrecto y la denegación de privilegios administrativos al viajero.

- [x] T8. H4 · Publicar un retraso o una cancelación
  - Aceptación. Minutos de 1 a 180; cancelación sin minutos; línea activa y parada asociada.
  - Comprobado. Se probaron 1, 180, 0 y 181 minutos, cancelación con NULL y parada ajena.

- [x] T9. H4 · Retirar un aviso propio
  - Aceptación. Un usuario puede retirar los suyos, nunca los de otro.
  - Comprobado. La retirada ajena falló, la del propietario tuvo éxito y el segundo intento no alteró el estado.

## Administración

- [x] T10. H5 · Gestionar líneas, paradas y asociaciones
  - Aceptación. Crear, editar y desactivar líneas; crear, editar y asociar paradas en orden.
  - Comprobado. Se creó una línea, se rechazó un duplicado, se vinculó una parada y se comprobó la desactivación.

- [x] T11. H5 · Moderar avisos como administrador
  - Aceptación. Solo el administrador retira un aviso ajeno.
  - Comprobado. Se denegó la moderación al viajero y el aviso retirado por administración desapareció de la consulta.

## Cierre

- [x] T12. Preparar la demo, revisar accesibilidad y empaquetar
  - Aceptación. Guion de 15 minutos, respaldo, pruebas y comandos de instalación.
  - Comprobado. Se importaron esquema y semilla en MariaDB, se recorrieron 15 casos de página con CGI y se generaron una presentación de ocho diapositivas y el vídeo de respaldo. La comprobación visual en el navegador del aula sigue pendiente.

## Revisión de la entrega

- [x] T13. Mejorar pantallas y ofrecer la demo local interactiva.
  - Evidencia. Commit previo 5a4d685, con ABRIR-DEMO.html y estilos.

- [x] T14. Unificar la presentación de las pantallas PHP
  - Aceptación. Cabecera con símbolo de autobús, controles legibles y formularios adaptables.

- [x] T15. Identificar el trayecto encima de sus avisos
  - Aceptación. La consulta identifica línea, sentido y parada incluso cuando no hay avisos.

- [x] T16. Guiar la elección de sentido y parada
  - Aceptación. Los selectores dependientes se activan al elegir su campo anterior y descartan selecciones incompatibles.

- [x] T17. Mostrar el retraso exacto en Mis avisos
  - Aceptación. El propietario puede identificar su aviso por minutos antes de retirarlo.

- [x] T18. Confirmar el retorno a moderación
  - Aceptación. Después de procesar la retirada, la pantalla muestra un mensaje de estado.

- [x] T19. Preparar la exposición de 15 minutos para los tres integrantes
  - Aceptación. La ficha se conserva y el guion y las diapositivas reparten las cinco partes evaluadas.

- [x] T20. Incorporar el recorrido reproducible de navegador y verificar la correspondencia del historial.
  - Aceptación. tests/navegador.py recorre las cinco historias en una instalación de prueba; cada tarea tiene un cambio de contenido distinto en Git.
