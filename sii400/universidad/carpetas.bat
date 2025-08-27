@echo off
rem Establece el título de la ventana de la consola
title Generador de Entorno - Sistema de Universidad

rem Notifica al usuario que el proceso ha comenzado
echo Creando la estructura de directorios y archivos para el proyecto "universidad"...
echo.

rem Crear el directorio raíz y navegar dentro de él
mkdir universidad
cd universidad

rem Crear la estructura de subdirectorios
echo Creando carpetas: controladores, modelos, vistas...
mkdir controladores
mkdir modelos
mkdir vistas
mkdir "vistas/modulos"
echo.

rem Crear los archivos base vacíos
echo Creando archivos PHP necesarios...
type nul > index.php
type nul > controladores/controlador-plantilla.php
type nul > controladores/controlador-usuarios.php
type nul > modelos/conexion.php
type nul > modelos/modelo-usuarios.php
type nul > vistas/plantilla.php
type nul > vistas/modulos/inicio.php
type nul > vistas/modulos/sesion.php
type nul > vistas/modulos/encabezado.php
type nul > vistas/modulos/menu.php
type nul > vistas/modulos/piedepagina.php
type nul > vistas/modulos/error404.php
type nul > vistas/modulos/usuarios.php
type nul > vistas/modulos/salir.php
echo.

rem Crear y escribir el contenido en el archivo .htaccess
echo Creando y configurando el archivo .htaccess...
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
    echo # REGLA CORREGIDA: Captura la ruta y la pasa como parametro GET
    echo RewriteRule ^(.*)$ index.php?ruta=$1 [L,QSA]
) > .htaccess
echo.

rem Mensaje de finalización exitosa
echo =================================================================
echo.
echo  Entorno de desarrollo para 'Sistema de Universidad' creado exitosamente!
echo.
echo =================================================================
echo.

rem Pausa la ejecución para que el usuario pueda leer el mensaje
pause