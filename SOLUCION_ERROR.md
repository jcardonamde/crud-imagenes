# 🔧 Solución de Errores - CRUD de Items con Imágenes

## ❌ Error 1: "Class 'Str' not found"
Al acceder a la aplicación, aparece el error:
```
Class 'Str' not found
```

### ✅ Solución
- **Eliminado**: El archivo `config/development.php` que causaba el problema
- **Ejecutar**: `install.bat` o seguir los pasos manuales

---

## ❌ Error 2: "Table 'sessions' doesn't exist"
Al acceder a la aplicación, aparece el error:
```
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'crud-imagenes.sessions' doesn't exist
```

### ✅ Solución Rápida
Ejecuta el script específico:
```bash
fix_sessions_error.bat
```

### ✅ Solución Manual
1. **Crear archivo .env** (si no existe):
   ```bash
   setup_env.bat
   ```

2. **Generar clave de aplicación**:
   ```bash
   php artisan key:generate
   ```

3. **Limpiar cache**:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   ```

4. **Ejecutar migraciones** (esto creará la tabla sessions):
   ```bash
   php artisan migrate
   ```

5. **Crear enlace simbólico**:
   ```bash
   php artisan storage:link
   ```

---

## 🚀 Instalación Automática Completa
Para evitar todos los errores, ejecuta:
```bash
install.bat
```

## 🔍 Verificación
Para verificar que todo funciona:
```bash
test_installation.php
```
Accede a: `http://localhost/crud-imagenes/test_installation.php`

## 📋 Pasos Manuales (si los scripts no funcionan)

### 1. Crear archivo .env manualmente
Crea un archivo `.env` en la raíz del proyecto con este contenido:
```env
APP_NAME="CRUD de Items con Imágenes"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_imagenes
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

### 2. Ejecutar comandos de Laravel
```bash
# Generar clave de aplicación
php artisan key:generate

# Limpiar cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Ejecutar migraciones (creará la tabla sessions)
php artisan migrate

# Crear enlace simbólico
php artisan storage:link
```

### 3. Verificar base de datos
- Asegúrate de que MySQL esté ejecutándose
- Crea una base de datos llamada `crud_imagenes`
- Verifica las credenciales en el archivo `.env`

## 🎯 Resultado Esperado
Después de seguir estos pasos, deberías poder acceder a:
`http://localhost/crud-imagenes/public`

Y ver la aplicación CRUD funcionando correctamente.

## 🆘 Si el problema persiste

1. **Verifica que PHP esté en el PATH**
2. **Confirma que Composer esté instalado**
3. **Verifica que MySQL esté ejecutándose**
4. **Revisa los logs de Laravel en `storage/logs/laravel.log`**
5. **Asegúrate de que la base de datos existe y es accesible**

---

**Los errores se debían a:**
1. **Error 1**: Archivo de configuración personalizado que usaba `Str::slug()` sin importar la clase
2. **Error 2**: Falta de ejecución de migraciones que crean la tabla `sessions`

**Ambos errores han sido solucionados con los scripts proporcionados.** 