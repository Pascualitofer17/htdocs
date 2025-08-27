@echo off
:: Configura la codificacion de la consola a UTF-8 para compatibilidad de caracteres.
chcp 65001 > nul
setlocal
TITLE Generador de Entorno PHP - Sistema de Preinscripcion

:: 1. Creacion del Directorio Raiz y desplazamiento al mismo.
echo Creando entorno para 'Sistema de Preinscripcion'...
md preinscripcion 2>nul
cd preinscripcion

:: 2. Generacion de la Estructura de Directorios del Patron MVC y recursos.
md controladores
md modelos
md vistas
md vendor
md vistas\css
md vistas\documentos
md vistas\img
md vistas\js
md vistas\modulos

:: 3. Creacion de Archivos de Configuracion Clave (.htaccess y composer.json).

:: Creacion del archivo .htaccess para URLs amigables.
(
    echo # Habilitar el motor de reescritura
    echo RewriteEngine On
    echo.
    echo # Evitar que se listen los directorios
    echo Options -Indexes
    echo.
    echo # Redirigir si la solicitud no es un archivo existente
    echo RewriteCond %%{REQUEST_FILENAME} !-f
    echo.
    echo # Redirigir si la solicitud no es un directorio existente
    echo RewriteCond %%{REQUEST_FILENAME} !-d
    echo.
    echo # Regla principal: enviar todas las demas solicitudes a index.php
    echo RewriteRule ^ index.php [L]
) > .htaccess

:: Creacion del archivo composer.json para dependencias PHP.
(
    echo {
    echo     "name": "tu-usuario/sistema-preinscripcion",
    echo     "description": "Proyecto del Sistema de Preinscripcion para gestionar estudiantes y carreras.",
    echo     "type": "project",
    echo     "license": "mit",
    echo     "authors": [
    echo         {
    echo             "name": "Tu Nombre",
    echo             "email": "tu-email@ejemplo.com"
    echo         }
    echo     ],
    echo     "require": {
    echo         "php": ">=7.4",
    echo         "dompdf/dompdf": "^2.0",
    echo         "phpoffice/phpspreadsheet": "^1.29"
    echo     },
    echo     "config": {
    echo         "optimize-autoloader": true
    echo     }
    echo }
) > composer.json

:: 4. Creacion de Archivos PHP y JS (Placeholders vacios).
type nul > index.php
type nul > controladores\controlador-plantilla.php
type nul > controladores\controlador-usuarios.php
type nul > controladores\controlador-carreras.php
type nul > controladores\controlador-estudiantes.php
type nul > modelos\conexion.php
type nul > modelos\modelo-usuarios.php
type nul > modelos\modelo-carreras.php
type nul > modelos\modelo-estudiantes.php
type nul > vistas\plantilla.php
type nul > vistas\modulos\sesion.php
type nul > vistas\modulos\inicio.php
type nul > vistas\modulos\encabezado.php
type nul > vistas\modulos\menu.php
type nul > vistas\modulos\piedepagina.php
type nul > vistas\modulos\error404.php
type nul > vistas\modulos\usuarios.php
type nul > vistas\modulos\carreras.php
type nul > vistas\modulos\estudiantes.php
type nul > vistas\modulos\preinscripcion.php
type nul > vistas\js\plantilla.js
type nul > vistas\js\usuarios.js
type nul > vistas\js\carreras.js

:: 5. Mensajes de Finalizacion en Consola.
cls
echo =================================================================
echo ==                                                             ==
echo ==    ENTORNO DE DESARROLLO 'SISTEMA DE PREINSCRIPCION' CREADO   ==
echo ==                                                             ==
echo =================================================================
echo.
echo [+] Estructura de carpetas y archivos generada con exito.
echo.
echo --^> PASO SIGUIENTE:
echo.
echo     1. Abre una terminal en la carpeta 'preinscripcion'.
echo     2. Ejecuta el siguiente comando para instalar las dependencias:
echo.
echo        composer install
echo.

endlocal