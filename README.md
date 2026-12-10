# Bus a Tiempo
**Víctor Juárez, Diego Villabaso y Alberto González · 2.º DAW · EIG**
Práctica 3 de Itinerario para la empleabilidad. Una web adaptable para consultar retrasos y cancelaciones comunicados por viajeros. El catálogo y los avisos iniciales son ficticios.

## Inicio rápido en Windows con XAMPP
1. Extrae el ZIP completo. En el panel de XAMPP pulsa **Start** junto a **MySQL**. La aplicación usa su propio servidor PHP.
2. En la carpeta del proyecto abre **iniciar-windows.cmd**. En la primera ejecución crea la base nueva `bus_a_tiempo`, sus tablas y un usuario de aplicación con permisos limitados. El instalador usa las credenciales locales predeterminadas de XAMPP. Conserva cualquier base o configuración que ya exista.
3. Deja la consola abierta y entra en **http://localhost:8000**. Para empezar elige **L1 → Estación → Plaza Mayor**. Para detener el servidor pulsa Ctrl+C.
4. Si Windows bloquea el .cmd, abre una terminal en la carpeta y ejecuta:
```powershell
C:\xampp\php\php.exe scripts/install.php
C:\xampp\php\php.exe -S localhost:8000 -t public
```
Si MySQL usa otro puerto, establece BUS_DB_PORT antes de instalar. Para una cuenta de instalación distinta, el script admite BUS_SETUP_USER y BUS_SETUP_PASSWORD en el entorno de la terminal. La aplicación guarda solo sus credenciales de uso limitado en config/database.php, excluido de Git.

## Equipo del aula con PHP 8.3 y MySQL 8.0
Requisitos: PHP con PDO MySQL y mbstring, MySQL 8.0.16 o posterior para CHECK. Para la batería aislada se usa también PDO SQLite. Comprueba con `php -v`, `php -m` y `mysql --version`. No requiere Composer, npm ni compilación.
1. Desde la raíz, ejecuta `php scripts/install.php` con MySQL iniciado. Si prefieres instalación manual, entra como administrador con `mysql -u root -p` y usa los comandos siguientes **sobre una base nueva**. Sustituye la contraseña del ejemplo por una local.
```sql
CREATE DATABASE bus_a_tiempo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bus_a_tiempo;
SOURCE database/schema.sql;
SOURCE database/seed.sql;
CREATE USER 'bus_app'@'localhost' IDENTIFIED BY 'SUSTITUYE_POR_UNA_CLAVE_LOCAL';
GRANT SELECT, INSERT, UPDATE, DELETE ON bus_a_tiempo.* TO 'bus_app'@'localhost';
```
2. Si has elegido instalación manual, copia config/database.example.php a config/database.php y escribe las credenciales del usuario limitado. Si ya hay datos, reutiliza la configuración de esa instalación.
3. Ejecuta `php -S localhost:8000 -t public`. La raíz pública del servidor es public/. Mantén fuera de ella config/, src/, tests/ y database/.
4. Para usar otro puerto web, ejecuta `php -S localhost:8001 -t public` y abre ese puerto.

## Preparar la demostración
Crea una cuenta ficticia de viajero desde «Crear cuenta». Registra otra con el correo **admin@example.invalid**. En una segunda terminal del proyecto ejecuta `php scripts/make-admin.php admin@example.invalid` (en XAMPP puedes sustituir php por C:\xampp\php\php.exe). Vuelve a entrar con esa segunda cuenta para ver Administración. Las contraseñas las eliges durante el registro. La cuenta de la semilla carece de acceso.
Los avisos iniciales caducan dos horas después de su publicación. Si montaste la demo otro día, publica uno nuevo justo antes de exponer.

## Comprobar la entrega
- `php tests/run.php` ejecuta la batería de reglas de negocio sobre una base temporal en memoria.
- `python tests/pages.py C:/xampp/php/php-cgi.exe` recorre las páginas reales mediante CGI, usando sesiones y una base efímera. Requiere Python 3 y PHP CGI. No modifica la base de la aplicación.
- `git log --reverse --oneline` muestra el historial de main con las veinte tareas y la planificación inicial; `git branch` muestra las ramas de trabajo.
- Consulta tests/manual-tests.md para el recorrido en navegador. docs/ contiene la presentación en PDF, el guion para 15 minutos, el diario y el vídeo de respaldo. El vídeo reproduce la salida de una ejecución de las pruebas de las páginas.

## Localizar una función
| Historia | Archivos |
|---|---|
| H1 Seleccionar trayecto | src/routes.php, templates/route-fields.php |
| H2 Consultar incidencias | src/reports.php, public/index.php |
| H3 Cuenta y sesión | src/auth.php, public/register.php, public/login.php |
| H4 Publicar y retirar avisos propios | public/report-create.php, public/my-reports.php, src/reports.php |
| H5 Mantener catálogo y moderar | public/admin/, src/catalog.php, src/moderation.php |
Para probar sin servidor, abre ABRIR-DEMO.html con doble clic. Esta demo local permite consultar, publicar y retirar avisos ficticios. Las cuentas y la administración están en la aplicación PHP.

## Verificación con navegador
En una instalación de prueba recién sembrada, con Chrome, ChromeDriver, Python y Selenium disponibles, ejecuta python tests/navegador.py desde la raíz con el servidor en el puerto 8000. Crea y modifica únicamente datos ficticios de esa instalación.

Repositorio: https://github.com/juarezruzvictor-debug/bus-a-tiempo . La rama main contiene Bus a Tiempo. La rama archivo-campusflow/main conserva intacto el historial del proyecto de partida.
