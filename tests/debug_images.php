<?php
/**
 * Script de diagnóstico específico para imágenes
 * Accede a: http://localhost/crud-imagenes/tests/debug_images.php
 */

echo "<h1>🔍 Diagnóstico Específico de Imágenes</h1>";

// 1. Verificar configuración actual
echo "<h2>1. Configuración Actual</h2>";
echo "<ul>";
echo "<li><strong>APP_URL:</strong> " . (getenv('APP_URL') ?: 'No configurado') . "</li>";
echo "<li><strong>APP_ENV:</strong> " . (getenv('APP_ENV') ?: 'No configurado') . "</li>";
echo "<li><strong>FILESYSTEM_DISK:</strong> " . (getenv('FILESYSTEM_DISK') ?: 'No configurado') . "</li>";
echo "</ul>";

// 2. Verificar directorios y enlaces
echo "<h2>2. Verificación de Archivos</h2>";
$directories = [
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

// 3. Verificar archivos de imágenes
echo "<h2>3. Archivos de Imágenes</h2>";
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

// 4. Verificar base de datos
echo "<h2>4. Base de Datos</h2>";
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=crud_imagenes", "root", "");
    $stmt = $pdo->query("SELECT id, title, image_filename FROM items ORDER BY id");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($items) > 0) {
        echo "✅ Se encontraron " . count($items) . " registros en la BD:<br>";
        foreach ($items as $item) {
            $filePath = 'storage/app/public/images/' . $item['image_filename'];
            $fileExists = file_exists($filePath);
            echo "   - ID: {$item['id']}, Título: {$item['title']}, Archivo: {$item['image_filename']} (" . ($fileExists ? "✅ Existe" : "❌ No existe") . ")<br>";
        }
    } else {
        echo "ℹ️ No hay registros en la base de datos<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error de conexión a BD: " . $e->getMessage() . "<br>";
}

// 5. Probar URLs generadas
echo "<h2>5. URLs Generadas</h2>";
if (count($items) > 0) {
    foreach ($items as $item) {
        $filePath = 'storage/app/public/images/' . $item['image_filename'];
        $fileExists = file_exists($filePath);
        
        if ($fileExists) {
            // URL que debería funcionar
            $correctUrl = 'http://localhost/crud-imagenes/public/storage/images/' . $item['image_filename'];
            echo "   - <strong>{$item['title']}:</strong> <a href='$correctUrl' target='_blank'>$correctUrl</a><br>";
        } else {
            echo "   - <strong>{$item['title']}:</strong> ❌ Archivo no encontrado: {$item['image_filename']}<br>";
        }
    }
}

// 6. Recomendaciones específicas
echo "<h2>6. Recomendaciones</h2>";
echo "<ol>";
echo "<li><strong>Si los archivos existen pero no se muestran:</strong>";
echo "<ul>";
echo "<li>Ejecuta: <code>fix_simple.bat</code></li>";
echo "<li>Verifica que el enlace simbólico existe: <code>php artisan storage:link</code></li>";
echo "<li>Limpia el cache: <code>php artisan config:clear</code></li>";
echo "</ul></li>";
echo "<li><strong>Si los archivos no existen:</strong>";
echo "<ul>";
echo "<li>Verifica que las imágenes se subieron correctamente</li>";
echo "<li>Revisa los logs de Laravel en <code>storage/logs/laravel.log</code></li>";
echo "</ul></li>";
echo "</ol>";

echo "<hr>";
echo "<p><em>Diagnóstico específico para imágenes</em></p>";
?> 