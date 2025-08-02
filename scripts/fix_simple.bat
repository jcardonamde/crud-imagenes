@echo off
echo ========================================
echo    Correccion Simple de Configuracion
echo ========================================
echo.

echo [1/3] Verificando archivo .env...
if not exist .env (
    echo ERROR: Archivo .env no encontrado
    echo Ejecuta primero: setup_env.bat
    pause
    exit /b 1
)

echo [2/3] Actualizando solo APP_URL...
REM Leer el archivo .env actual y actualizar solo APP_URL
powershell -Command "(Get-Content .env) -replace 'APP_URL=.*', 'APP_URL=http://localhost/crud-imagenes/public' | Set-Content .env"

echo [3/3] Limpiando cache...
php artisan config:clear
php artisan cache:clear

echo.
echo ========================================
echo    Configuracion actualizada!
echo ========================================
echo.
echo Cambios realizados:
echo - APP_URL actualizado a: http://localhost/crud-imagenes/public
echo - Cache limpiado
echo.
echo Ahora las imágenes deberían mostrarse correctamente.
echo Prueba accediendo a: http://localhost/crud-imagenes/public
echo.
pause 