@echo off
echo ========================================
echo    Solucionando Error de Sesiones
echo ========================================
echo.

echo [1/5] Verificando archivo .env...
if not exist .env (
    echo ERROR: Archivo .env no encontrado
    echo Ejecuta primero: setup_env.bat
    pause
    exit /b 1
)

echo [2/5] Generando clave de aplicacion...
php artisan key:generate
if %errorlevel% neq 0 (
    echo ERROR: No se pudo generar la clave de aplicacion
    pause
    exit /b 1
)

echo [3/5] Limpiando cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo [4/5] Ejecutando migraciones (incluyendo sessions)...
php artisan migrate
if %errorlevel% neq 0 (
    echo ERROR: No se pudieron ejecutar las migraciones
    echo Asegurate de que:
    echo - MySQL esté ejecutándose
    echo - La base de datos 'crud_imagenes' existe
    echo - Las credenciales en .env son correctas
    pause
    exit /b 1
)

echo [5/5] Creando enlace simbólico...
php artisan storage:link
if %errorlevel% neq 0 (
    echo ADVERTENCIA: No se pudo crear el enlace simbólico
    echo Esto puede causar problemas con las imágenes.
)

echo.
echo ========================================
echo    Error de sesiones solucionado!
echo ========================================
echo.
echo Ahora puedes acceder a:
echo http://localhost/crud-imagenes/public
echo.
pause 