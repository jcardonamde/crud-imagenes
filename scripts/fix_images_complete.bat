@echo off
echo ========================================
echo    Solucion Completa de Imagenes
echo ========================================
echo.

echo [1/6] Verificando archivo .env...
if not exist .env (
    echo ERROR: Archivo .env no encontrado
    echo Ejecuta primero: setup_env.bat
    pause
    exit /b 1
)

echo [2/6] Actualizando APP_URL...
powershell -Command "(Get-Content .env) -replace 'APP_URL=.*', 'APP_URL=http://localhost/crud-imagenes/public' | Set-Content .env"

echo [3/6] Verificando directorio de storage...
if not exist "storage\app\public\images" (
    echo Creando directorio de imágenes...
    mkdir "storage\app\public\images"
) else (
    echo Directorio de imágenes existe.
)

echo [4/6] Verificando enlace simbólico...
if not exist "public\storage" (
    echo Creando enlace simbólico...
    php artisan storage:link
) else (
    echo Enlace simbólico existe.
)

echo [5/6] Corrigiendo archivo .htaccess...
echo # Allow access to image files only > "storage\app\public\images\.htaccess"
echo ^<FilesMatch "\.(jpg^|jpeg^|png^|gif^|webp)$"^> >> "storage\app\public\images\.htaccess"
echo     Order Allow,Deny >> "storage\app\public\images\.htaccess"
echo     Allow from all >> "storage\app\public\images\.htaccess"
echo ^</FilesMatch^> >> "storage\app\public\images\.htaccess"
echo. >> "storage\app\public\images\.htaccess"
echo # Deny access to all other files >> "storage\app\public\images\.htaccess"
echo ^<FilesMatch "^(?!.*\.(jpg^|jpeg^|png^|gif^|webp)$)"^> >> "storage\app\public\images\.htaccess"
echo     Order Deny,Allow >> "storage\app\public\images\.htaccess"
echo     Deny from all >> "storage\app\public\images\.htaccess"
echo ^</FilesMatch^> >> "storage\app\public\images\.htaccess"
echo. >> "storage\app\public\images\.htaccess"
echo # Prevent execution of PHP files >> "storage\app\public\images\.htaccess"
echo ^<FilesMatch "\.php$"^> >> "storage\app\public\images\.htaccess"
echo     Order Deny,Allow >> "storage\app\public\images\.htaccess"
echo     Deny from all >> "storage\app\public\images\.htaccess"
echo ^</FilesMatch^> >> "storage\app\public\images\.htaccess"

echo [6/6] Limpiando cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo ========================================
echo    Solucion completada!
echo ========================================
echo.
echo Cambios realizados:
echo - APP_URL actualizado a: http://localhost/crud-imagenes/public
echo - Directorio de imágenes verificado
echo - Enlace simbólico verificado
echo - Archivo .htaccess corregido
echo - Cache limpiado
echo.
echo Ahora las imágenes deberían mostrarse correctamente.
echo Prueba accediendo a: http://localhost/crud-imagenes/public
echo.
echo Para verificar: http://localhost/crud-imagenes/debug_images.php
echo.
pause 