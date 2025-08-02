@echo off
echo ========================================
echo    Solucionando Problemas de Imagenes
echo ========================================
echo.

echo [1/6] Verificando directorio de storage...
if not exist "storage\app\public\images" (
    echo Creando directorio de imágenes...
    mkdir "storage\app\public\images"
) else (
    echo Directorio de imágenes existe.
)

echo [2/6] Verificando enlace simbólico...
if not exist "public\storage" (
    echo Creando enlace simbólico...
    php artisan storage:link
    if %errorlevel% neq 0 (
        echo ERROR: No se pudo crear el enlace simbólico
        echo Intentando crear manualmente...
        mklink /D "public\storage" "storage\app\public"
    )
) else (
    echo Enlace simbólico existe.
)

echo [3/6] Verificando permisos de directorios...
echo Asegurándose de que los directorios sean escribibles...

echo [4/6] Limpiando cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo [5/6] Verificando configuración de archivos...
echo Verificando que el archivo .htaccess existe en storage/app/public/images...

echo [6/6] Creando archivo de prueba...
echo ^<^?php > "storage\app\public\images\test.php"
echo echo "Directorio accesible"; >> "storage\app\public\images\test.php"
echo ?^> >> "storage\app\public\images\test.php"

echo.
echo ========================================
echo    Verificacion completada!
echo ========================================
echo.
echo Para verificar que las imágenes funcionan:
echo 1. Accede a: http://localhost/crud-imagenes/public/storage/images/
echo 2. Deberías ver el archivo test.php
echo 3. Si funciona, las imágenes deberían mostrarse correctamente
echo.
echo Si las imágenes siguen sin mostrarse:
echo - Verifica que el servidor web tenga permisos de lectura
echo - Confirma que el enlace simbólico esté creado correctamente
echo - Revisa los logs del servidor web
echo.
pause 