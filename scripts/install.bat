@echo off
echo ========================================
echo    Instalacion CRUD de Items con Imagenes
echo ========================================
echo.

echo [1/7] Instalando dependencias de Composer...
composer install
if %errorlevel% neq 0 (
    echo ERROR: No se pudo instalar las dependencias de Composer
    pause
    exit /b 1
)

echo [2/7] Instalando dependencias de NPM...
npm install
if %errorlevel% neq 0 (
    echo ERROR: No se pudo instalar las dependencias de NPM
    pause
    exit /b 1
)

echo [3/7] Configurando archivo .env...
if not exist .env (
    call setup_env.bat
) else (
    echo El archivo .env ya existe.
)

echo [4/7] Generando clave de aplicacion...
php artisan key:generate
if %errorlevel% neq 0 (
    echo ERROR: No se pudo generar la clave de aplicacion
    pause
    exit /b 1
)

echo [5/7] Ejecutando migraciones...
php artisan migrate
if %errorlevel% neq 0 (
    echo ERROR: No se pudieron ejecutar las migraciones
    echo Asegurate de que la base de datos existe y las credenciales son correctas.
    pause
    exit /b 1
)

echo [6/7] Creando enlace simbólico para storage...
php artisan storage:link
if %errorlevel% neq 0 (
    echo ADVERTENCIA: No se pudo crear el enlace simbólico
    echo Esto puede causar problemas con las imágenes.
)

echo [7/7] Limpiando cache de configuración...
php artisan config:clear
php artisan cache:clear

echo.
echo ========================================
echo    Instalacion completada exitosamente!
echo ========================================
echo.
echo Para acceder a la aplicacion:
echo 1. Inicia tu servidor web (Laragon, XAMPP, etc.)
echo 2. Navega a: http://localhost/crud-imagenes/public
echo.
echo Si tienes problemas:
echo - Verifica que MySQL esté ejecutándose
echo - Confirma las credenciales en el archivo .env
echo - Asegúrate de que la base de datos existe
echo.
pause 