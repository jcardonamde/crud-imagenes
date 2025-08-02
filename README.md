# 📸 CRUD de Items con Imágenes

Una aplicación web completa desarrollada en Laravel que implementa un CRUD (Create, Read, Update, Delete) para gestionar items con imágenes.

## 🚀 Características

- ✅ **CRUD Completo**: Crear, leer, editar y eliminar items
- 🖼️ **Gestión de Imágenes**: Subida de imágenes con validación de tipo y tamaño
- 🔒 **Seguridad**: Protección CSRF, validación de archivos, escape de datos
- 📱 **Responsive**: Interfaz moderna y adaptable a dispositivos móviles
- 🎨 **UI/UX**: Diseño atractivo con preview de imágenes
- 🛡️ **Validación**: Validación del lado servidor y cliente

🎥 Demostración

Puedes ver una demostración del funcionamiento del proyecto en el siguiente enlace:
👉 [Visita el proyecto CRUD Imágenes](https://www.youtube.com/watch?v=mc_2x7biv9E)

<br>

## 📋 Requisitos

- PHP 8.0 o superior
- Composer
- MySQL 5.7+ o MariaDB 10.2+
- Servidor web (Apache/Nginx)
- Laragon (recomendado para desarrollo local)

## 🛠️ Instalación

### 1. Clonar el proyecto
```bash
git clone https://github.com/jcardonamde/crud-imagenes.git
cd crud-imagenes
```

### 2. Instalar dependencias
```bash
composer install
npm install
```

### 3. Configurar el archivo .env
Copia el archivo `.env.example` a `.env` y configura las siguientes variables:

```env
APP_NAME="CRUD de Items con Imágenes"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/crud-imagenes/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_imagenes
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generar clave de aplicación
```bash
php artisan key:generate
```

### 5. Crear la base de datos
Crea una base de datos MySQL llamada `crud_imagenes` (o el nombre que prefieras y actualiza el .env)

### 6. Ejecutar migraciones
```bash
php artisan migrate
```

### 7. Crear enlace simbólico para storage
```bash
php artisan storage:link
```

### 8. Configurar permisos (Linux/Mac)
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 9. Compilar assets (opcional)
```bash
npm run dev
```

## 🎯 Uso

### Acceder a la aplicación
1. Inicia tu servidor web (Laragon, XAMPP, etc.)
2. Navega a `http://localhost/crud-imagenes/public`
3. La aplicación te redirigirá automáticamente al listado de items

### Funcionalidades disponibles

#### 📝 Crear Item
- Completa el formulario con título e imagen
- La imagen debe ser JPG, PNG o WEBP
- Tamaño máximo: 5MB
- Preview en tiempo real de la imagen

#### 👁️ Ver Items
- Listado de todos los items con imágenes
- Información de fecha de creación y modificación
- Diseño responsive en tarjetas

#### ✏️ Editar Item
- Modificar título del item
- Opcionalmente reemplazar la imagen
- Mantiene la imagen anterior si no se sube una nueva

#### 🗑️ Eliminar Item
- Elimina el item y su imagen asociada
- Confirmación antes de eliminar

## 🔒 Características de Seguridad

- **Protección CSRF**: Todos los formularios incluyen tokens CSRF
- **Validación de archivos**: Verificación de tipo MIME real
- **Escape de datos**: Prevención de XSS
- **Nombres únicos**: Generación segura de nombres de archivo
- **Límites de tamaño**: Restricción de 5MB por imagen
- **Protección de directorios**: .htaccess para prevenir ejecución de código

## 📁 Estructura del Proyecto

```
crud-imagenes/
├── app/
│   ├── Http/Controllers/
│   │   └── ItemController.php
│   └── Models/
│       └── Item.php
├── database/
│   └── migrations/
│       └── 2024_01_01_000003_create_items_table.php
├── resources/
│   └── views/
│       └── items/
│           ├── index.blade.php
│           └── edit.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/public/images/
└── public/
```

## 🐛 Solución de Problemas

### Error de permisos en storage
```bash
chmod -R 775 storage
```

### Error de enlace simbólico
```bash
php artisan storage:link
```

### Error de base de datos
- Verifica que MySQL esté ejecutándose
- Confirma las credenciales en `.env`
- Asegúrate de que la base de datos existe

### Imágenes no se muestran
- Verifica que el enlace simbólico esté creado
- Confirma permisos en `storage/app/public/images`

## 🚀 Despliegue

### Para producción:
1. Cambia `APP_ENV=production` en `.env`
2. Cambia `APP_DEBUG=false` en `.env`
3. Configura credenciales de base de datos de producción
4. Ejecuta `php artisan config:cache`
5. Ejecuta `php artisan route:cache`

## 👨‍💻 Autor

**Desarrollado por:**

👥 Daniel Alejandro Vargas Uzuriaga <br>
👥 Daniela López Chica <br>
👥 Jonathan Cardona Calderon <br>
👥 Luz Eleidis Baldovino González

:computer: Programa Tecnólogo en Análisis y Desarrollo de Software
Ficha Técnica 2977435

![Logo SENA](https://docs.google.com/drawings/d/e/2PACX-1vRHtXZUAI_yYltgXtZnIChIn1CDQyMCtZJLQ8R-5TiVO_IjaDVPsQnYlPEotP63Jz_I06loshw4yA1X/pub?w=50&h=50)

---

**Desarrollado con ❤️ usando Laravel** 
