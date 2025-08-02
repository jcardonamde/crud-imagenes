<?php
/**
 * Script de prueba para verificar la instalación del CRUD de Items
 * Ejecuta este archivo desde el navegador para verificar que todo funciona
 */

// Verificar que estamos en el directorio correcto
if (!file_exists('artisan')) {
    die('❌ Error: Este script debe ejecutarse desde el directorio raíz del proyecto Laravel');
}

echo "<h1>🧪 Prueba de Instalación - CRUD de Items con Imágenes</h1>";

// 1. Verificar PHP
echo "<h2>1. Verificación de PHP</h2>";
echo "✅ Versión de PHP: " . PHP_VERSION . "<br>";
echo "✅ Extensión fileinfo: " . (extension_loaded('fileinfo') ? 'Disponible' : 'No disponible') . "<br>";
echo "✅ Extensión PDO: " . (extension_loaded('pdo') ? 'Disponible' : 'No disponible') . "<br>";
echo "✅ Extensión PDO MySQL: " . (extension_loaded('pdo_mysql') ? 'Disponible' : 'No disponible') . "<br>";

// 2. Verificar archivos de configuración
echo "<h2>2. Verificación de Archivos</h2>";
$requiredFiles = [
    '.env' => 'Archivo de configuración',
    'composer.json' => 'Dependencias de Composer',
    'package.json' => 'Dependencias de NPM',
    'artisan' => 'Consola de Laravel',
    'app/Models/Item.php' => 'Modelo Item',
    'app/Http/Controllers/ItemController.php' => 'Controlador Item',
    'database/migrations/2024_01_01_000003_create_items_table.php' => 'Migración de Items',
    'resources/views/items/index.blade.php' => 'Vista principal',
    'resources/views/items/edit.blade.php' => 'Vista de edición',
    'routes/web.php' => 'Rutas web',
    'storage/app/public/images/.htaccess' => 'Protección de directorio',
];

foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $description: $file<br>";
    } else {
        echo "❌ $description: $file (NO ENCONTRADO)<br>";
    }
}

// 3. Verificar directorios
echo "<h2>3. Verificación de Directorios</h2>";
$requiredDirs = [
    'storage/app/public/images' => 'Directorio de imágenes',
    'bootstrap/cache' => 'Cache de Laravel',
    'storage/logs' => 'Logs de Laravel',
];

foreach ($requiredDirs as $dir => $description) {
    if (is_dir($dir)) {
        echo "✅ $description: $dir<br>";
    } else {
        echo "❌ $description: $dir (NO ENCONTRADO)<br>";
    }
}

// 4. Verificar permisos (solo en sistemas Unix)
echo "<h2>4. Verificación de Permisos</h2>";
if (function_exists('posix_getpwuid')) {
    $storageWritable = is_writable('storage');
    $bootstrapWritable = is_writable('bootstrap/cache');
    
    echo "✅ Storage escribible: " . ($storageWritable ? 'Sí' : 'No') . "<br>";
    echo "✅ Bootstrap/cache escribible: " . ($bootstrapWritable ? 'Sí' : 'No') . "<br>";
} else {
    echo "ℹ️ Verificación de permisos no disponible en Windows<br>";
}

// 5. Verificar configuración de base de datos
echo "<h2>5. Verificación de Base de Datos</h2>";
if (file_exists('.env')) {
    $envContent = file_get_contents('.env');
    $dbHost = preg_match('/DB_HOST=([^\r\n]+)/', $envContent, $matches) ? $matches[1] : 'No configurado';
    $dbDatabase = preg_match('/DB_DATABASE=([^\r\n]+)/', $envContent, $matches) ? $matches[1] : 'No configurado';
    $dbUsername = preg_match('/DB_USERNAME=([^\r\n]+)/', $envContent, $matches) ? $matches[1] : 'No configurado';
    
    echo "✅ Host de BD: $dbHost<br>";
    echo "✅ Base de datos: $dbDatabase<br>";
    echo "✅ Usuario de BD: $dbUsername<br>";
    
    // Intentar conectar a la base de datos
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbDatabase", $dbUsername, '');
        echo "✅ Conexión a BD: Exitosa<br>";
        
        // Verificar si la tabla items existe
        $stmt = $pdo->query("SHOW TABLES LIKE 'items'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabla 'items': Existe<br>";
            
            // Contar registros
            $stmt = $pdo->query("SELECT COUNT(*) FROM items");
            $count = $stmt->fetchColumn();
            echo "✅ Registros en tabla: $count<br>";
        } else {
            echo "❌ Tabla 'items': No existe (ejecuta 'php artisan migrate')<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Conexión a BD: Falló - " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ Archivo .env no encontrado<br>";
}

// 6. Verificar enlace simbólico
echo "<h2>6. Verificación de Enlace Simbólico</h2>";
if (is_link('public/storage')) {
    echo "✅ Enlace simbólico storage: Existe<br>";
} else {
    echo "❌ Enlace simbólico storage: No existe (ejecuta 'php artisan storage:link')<br>";
}

// 7. Resumen
echo "<h2>7. Resumen</h2>";
echo "<p><strong>Para completar la instalación:</strong></p>";
echo "<ol>";
echo "<li>Configura las credenciales de base de datos en el archivo .env</li>";
echo "<li>Ejecuta: php artisan migrate</li>";
echo "<li>Ejecuta: php artisan storage:link</li>";
echo "<li>Ejecuta: php artisan db:seed (opcional, para datos de prueba)</li>";
echo "<li>Inicia tu servidor web y navega a: http://localhost/crud-imagenes/public</li>";
echo "</ol>";

echo "<p><strong>Si encuentras errores:</strong></p>";
echo "<ul>";
echo "<li>Verifica que MySQL esté ejecutándose</li>";
echo "<li>Confirma las credenciales en .env</li>";
echo "<li>Asegúrate de que la base de datos existe</li>";
echo "<li>Verifica los permisos de los directorios storage y bootstrap/cache</li>";
echo "</ul>";

echo "<hr>";
echo "<p><em>Script de prueba generado automáticamente</em></p>";
?> 