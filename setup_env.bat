@echo off
echo Configurando archivo .env...

if not exist .env (
    echo APP_NAME="CRUD de Items con Imágenes" > .env
    echo APP_ENV=local >> .env
    echo APP_KEY= >> .env
    echo APP_DEBUG=true >> .env
    echo APP_URL=http://localhost >> .env
    echo. >> .env
    echo LOG_CHANNEL=stack >> .env
    echo LOG_DEPRECATIONS_CHANNEL=null >> .env
    echo LOG_LEVEL=debug >> .env
    echo. >> .env
    echo DB_CONNECTION=mysql >> .env
    echo DB_HOST=127.0.0.1 >> .env
    echo DB_PORT=3306 >> .env
    echo DB_DATABASE=crud_imagenes >> .env
    echo DB_USERNAME=root >> .env
    echo DB_PASSWORD= >> .env
    echo. >> .env
    echo BROADCAST_DRIVER=log >> .env
    echo CACHE_DRIVER=file >> .env
    echo FILESYSTEM_DISK=local >> .env
    echo QUEUE_CONNECTION=sync >> .env
    echo SESSION_DRIVER=file >> .env
    echo SESSION_LIFETIME=120 >> .env
    echo. >> .env
    echo MEMCACHED_HOST=127.0.0.1 >> .env
    echo. >> .env
    echo REDIS_HOST=127.0.0.1 >> .env
    echo REDIS_PASSWORD=null >> .env
    echo REDIS_PORT=6379 >> .env
    echo. >> .env
    echo MAIL_MAILER=smtp >> .env
    echo MAIL_HOST=mailpit >> .env
    echo MAIL_PORT=1025 >> .env
    echo MAIL_USERNAME=null >> .env
    echo MAIL_PASSWORD=null >> .env
    echo MAIL_ENCRYPTION=null >> .env
    echo MAIL_FROM_ADDRESS="hello@example.com" >> .env
    echo MAIL_FROM_NAME="${APP_NAME}" >> .env
    echo. >> .env
    echo AWS_ACCESS_KEY_ID= >> .env
    echo AWS_SECRET_ACCESS_KEY= >> .env
    echo AWS_DEFAULT_REGION=us-east-1 >> .env
    echo AWS_BUCKET= >> .env
    echo AWS_USE_PATH_STYLE_ENDPOINT=false >> .env
    echo. >> .env
    echo PUSHER_APP_ID= >> .env
    echo PUSHER_APP_KEY= >> .env
    echo PUSHER_APP_SECRET= >> .env
    echo PUSHER_HOST= >> .env
    echo PUSHER_PORT=443 >> .env
    echo PUSHER_SCHEME=https >> .env
    echo PUSHER_APP_CLUSTER=mt1 >> .env
    echo. >> .env
    echo VITE_APP_NAME="${APP_NAME}" >> .env
    echo VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}" >> .env
    echo VITE_PUSHER_HOST="${PUSHER_HOST}" >> .env
    echo VITE_PUSHER_PORT="${PUSHER_PORT}" >> .env
    echo VITE_PUSHER_SCHEME="${PUSHER_SCHEME}" >> .env
    echo VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}" >> .env
    
    echo Archivo .env creado exitosamente!
) else (
    echo El archivo .env ya existe.
)

echo.
echo Ahora ejecuta los siguientes comandos:
echo 1. php artisan key:generate
echo 2. php artisan migrate
echo 3. php artisan storage:link
echo.
pause 