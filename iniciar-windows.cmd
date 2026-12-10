@echo off
setlocal
cd /d "%~dp0"
set "BUS_PHP=php"
if exist "C:\xampp\php\php.exe" set "BUS_PHP=C:\xampp\php\php.exe"
if not exist "config\database.php" (
    echo Inicia MySQL desde XAMPP antes de continuar.
    "%BUS_PHP%" scripts\install.php
    if errorlevel 1 goto problema
)
echo Abre http://localhost:8000 en el navegador. Para detener: Ctrl+C.
"%BUS_PHP%" -S localhost:8000 -t public
if errorlevel 1 goto problema
exit /b 0
:problema
echo Consulta README.md para la instalacion manual.
pause
exit /b 1
