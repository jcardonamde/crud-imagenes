@echo off
echo ========================================
echo    Corrigiendo Configuracion de URL
echo ========================================
echo.

echo [1/4] Verificando archivo .env...
if not exist .env (
    echo ERROR: Archivo .env no encontrado
    echo Ejecuta primero: setup_env.bat
    pause
    exit /b 1
)

echo [2/4] Actualizando APP_URL para subdirectorio...
echo Actualizando APP_URL en .env...

REM Crear archivo temporal con la configuración corregida
echo APP_NAME="CRUD de Items con Imágenes" > .env.temp
echo APP_ENV=local >> .env.temp
echo APP_KEY= >> .env.temp
echo APP_DEBUG=true >> .env.temp
echo APP_URL=http://localhost/crud-imagenes >> .env.temp
echo. >> .env.temp
echo LOG_CHANNEL=stack >> .env.temp
echo LOG_DEPRECATIONS_CHANNEL=null >> .env.temp
echo LOG_LEVEL=debug >> .env.temp
echo. >> .env.temp
echo DB_CONNECTION=mysql >> .env.temp
echo DB_HOST=127.0.0.1 >> .env.temp
echo DB_PORT=3306 >> .env.temp
echo DB_DATABASE=crud_imagenes >> .env.temp
echo DB_USERNAME=root >> .env.temp
echo DB_PASSWORD= >> .env.temp
echo. >> .env.temp
echo BROADCAST_DRIVER=log >> .env.temp
echo CACHE_DRIVER=file >> .env.temp
echo FILESYSTEM_DISK=local >> .env.temp
echo QUEUE_CONNECTION=sync >> .env.temp
echo SESSION_DRIVER=file >> .env.temp
echo SESSION_LIFETIME=120 >> .env.temp
echo. >> .env.temp
echo MEMCACHED_HOST=127.0.0.1 >> .env.temp
echo. >> .env.temp
echo REDIS_HOST=127.0.0.1 >> .env.temp
echo REDIS_PASSWORD=null >> .env.temp
echo REDIS_PORT=6379 >> .env.temp
echo. >> .env.temp
echo MAIL_MAILER=smtp >> .env.temp
echo MAIL_HOST=mailpit >> .env.temp
echo MAIL_PORT=1025 >> .env.temp
echo MAIL_USERNAME=null >> .env.temp
echo MAIL_PASSWORD=null >> .env.temp
echo MAIL_ENCRYPTION=null >> .env.temp
echo MAIL_FROM_ADDRESS="hello@example.com" >> .env.temp
echo MAIL_FROM_NAME="${APP_NAME}" >> .env.temp
echo. >> .env.temp
echo AWS_ACCESS_KEY_ID= >> .env.temp
echo AWS_SECRET_ACCESS_KEY= >> .env.temp
echo AWS_DEFAULT_REGION=us-east-1 >> .env.temp
echo AWS_BUCKET= >> .env.temp
echo AWS_USE_PATH_STYLE_ENDPOINT=false >> .env.temp
echo. >> .env.temp
echo PUSHER_APP_ID= >> .env.temp
echo PUSHER_APP_KEY= >> .env.temp
echo PUSHER_APP_SECRET= >> .env.temp
echo PUSHER_HOST= >> .env.temp
echo PUSHER_PORT=443 >> .env.temp
echo PUSHER_SCHEME=https >> .env.temp
echo PUSHER_APP_CLUSTER=mt1 >> .env.temp
echo. >> .env.temp
echo VITE_APP_NAME="${APP_NAME}" >> .env.temp
echo VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}" >> .env.temp
echo VITE_PUSHER_HOST="${PUSHER_HOST}" >> .env.temp
echo VITE_PUSHER_PORT="${PUSHER_PORT}" >> .env.temp
echo VITE_PUSHER_SCHEME="${PUSHER_SCHEME}" >> .env.temp
echo VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}" >> .env.temp

REM Reemplazar el archivo .env
move .env.temp .env

echo [3/4] Generando nueva clave de aplicación...
php artisan key:generate

echo [4/4] Limpiando cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo ========================================
echo    Configuracion corregida!
echo ========================================
echo.
echo Cambios realizados:
echo - APP_URL actualizado a: http://localhost/crud-imagenes
echo - Clave de aplicación regenerada
echo - Cache limpiado
echo.
echo Ahora las imágenes deberían mostrarse correctamente.
echo Prueba accediendo a: http://localhost/crud-imagenes/public
echo.
pause 