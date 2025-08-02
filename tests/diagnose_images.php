<?php
/**
 * Script de diagnóstico para problemas con imágenes
 * Accede a: http://localhost/crud-imagenes/tests/diagnose_images.php
 */

echo "<h1>🔍 Diagnóstico de Imágenes - CRUD de Items</h1>";

// 1. Verificar directorios
echo "<h2>1. Verificación de Directorios</h2>";
$directories = [
    'storage/app/public' => 'Directorio principal de storage',
    'storage/app/public/images' => 'Directorio de imágenes',
    'public/storage' => 'Enlace simbólico',
    'public/storage/images' => 'Enlace simbólico de imágenes'
];

foreach ($directories as $dir => $description) {
    if (is_dir($dir)) {
        echo "✅ $description: $dir<br>";
        if (is_writable($dir)) {
            echo "   - Permisos: Escribible<br>";
        } else {
            echo "   - Permisos: Solo lectura<br>";
        }
    } else {
        echo "❌ $description: $dir (NO EXISTE)<br>";
    }
}

// 2. Verificar enlace simbólico
echo "<h2>2. Verificación de Enlace Simbólico</h2>";
if (is_link('public/storage')) {
    echo "✅ Enlace simbólico existe<br>";
    $target = readlink('public/storage');
    echo "   - Apunta a: $target<br>";
} else {
    echo "❌ Enlace simbólico no existe<br>";
    echo "   - Ejecuta: php artisan storage:link<br>";
}

// 3. Verificar archivos de configuración
echo "<h2>3. Verificación de Configuración</h2>";
if (file_exists('.env')) {
    echo "✅ Archivo .env existe<br>";
    $envContent = file_get_contents('.env');
    if (strpos($envContent, 'FILESYSTEM_DISK=local') !== false) {
        echo "   - FILESYSTEM_DISK: local<br>";
    } else {
        echo "   - FILESYSTEM_DISK: No configurado<br>";
    }
} else {
    echo "❌ Archivo .env no existe<br>";
}

// 4. Verificar archivos de imágenes existentes
echo "<h2>4. Archivos de Imágenes</h2>";
$imageDir = 'storage/app/public/images';
if (is_dir($imageDir)) {
    $files = scandir($imageDir);
    $imageFiles = array_filter($files, function($file) {
        return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']);
    });
    
    if (count($imageFiles) > 0) {
        echo "✅ Se encontraron " . count($imageFiles) . " archivos de imagen:<br>";
        foreach ($imageFiles as $file) {
            $filePath = $imageDir . '/' . $file;
            $fileSize = filesize($filePath);
            echo "   - $file (" . number_format($fileSize / 1024, 2) . " KB)<br>";
        }
    } else {
        echo "ℹ️ No se encontraron archivos de imagen<br>";
    }
} else {
    echo "❌ Directorio de imágenes no existe<br>";
}

// 5. Verificar acceso web
echo "<h2>5. Verificación de Acceso Web</h2>";
$testUrl = 'http://localhost/crud-imagenes/public/storage/images/';
echo "   - URL de prueba: $testUrl<br>";
echo "   - Verifica manualmente si puedes acceder a esta URL<br>";

// 6. Verificar base de datos
echo "<h2>6. Verificación de Base de Datos</h2>";
try {
    // Intentar conectar a la base de datos
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=crud_imagenes", "root", "");
    
    // Verificar tabla items
    $stmt = $pdo->query("SHOW TABLES LIKE 'items'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'items' existe<br>";
        
        // Contar registros
        $stmt = $pdo->query("SELECT COUNT(*) FROM items");
        $count = $stmt->fetchColumn();
        echo "   - Registros en tabla: $count<br>";
        
        // Mostrar algunos registros
        if ($count > 0) {
            $stmt = $pdo->query("SELECT id, title, image_filename FROM items LIMIT 5");
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "   - Primeros registros:<br>";
            foreach ($items as $item) {
                echo "     * ID: {$item['id']}, Título: {$item['title']}, Archivo: {$item['image_filename']}<br>";
            }
        }
    } else {
        echo "❌ Tabla 'items' no existe<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error de conexión a BD: " . $e->getMessage() . "<br>";
}

// 7. Recomendaciones
echo "<h2>7. Recomendaciones</h2>";
echo "<ul>";
echo "<li>Si el enlace simbólico no existe, ejecuta: <code>php artisan storage:link</code></li>";
echo "<li>Si los directorios no son escribibles, ajusta los permisos</li>";
echo "<li>Si las imágenes no se muestran, verifica la configuración del servidor web</li>";
echo "<li>Revisa los logs de Laravel en <code>storage/logs/laravel.log</code></li>";
echo "</ul>";

// 8. Comandos útiles
echo "<h2>8. Comandos Útiles</h2>";
echo "<code>";
echo "php artisan storage:link<br>";
echo "php artisan config:clear<br>";
echo "php artisan cache:clear<br>";
echo "php artisan view:clear<br>";
echo "</code>";

echo "<hr>";
echo "<p><em>Script de diagnóstico generado automáticamente</em></p>";
?> 