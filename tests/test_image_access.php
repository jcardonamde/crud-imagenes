<?php
/**
 * Script para probar acceso directo a imágenes
 * Accede a: http://localhost/crud-imagenes/tests/test_image_access.php
 */

echo "<h1>🔗 Prueba de Acceso a Imágenes</h1>";

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=crud_imagenes", "root", "");
    $stmt = $pdo->query("SELECT id, title, image_filename FROM items ORDER BY id");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($items) > 0) {
        echo "<h2>📋 Probando Acceso a Imágenes</h2>";
        
        foreach ($items as $item) {
            $filePath = 'storage/app/public/images/' . $item['image_filename'];
            $fileExists = file_exists($filePath);
            $imageUrl = 'http://localhost/crud-imagenes/public/storage/images/' . $item['image_filename'];
            
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
            echo "<h3>{$item['title']}</h3>";
            echo "<p><strong>Archivo:</strong> {$item['image_filename']}</p>";
            echo "<p><strong>Existe en disco:</strong> " . ($fileExists ? "✅ Sí" : "❌ No") . "</p>";
            echo "<p><strong>URL:</strong> <a href='$imageUrl' target='_blank'>$imageUrl</a></p>";
            
            if ($fileExists) {
                echo "<p><strong>Acceso directo:</strong> ";
                $headers = @get_headers($imageUrl);
                if ($headers && strpos($headers[0], '200') !== false) {
                    echo "✅ Accesible (200 OK)";
                } elseif ($headers && strpos($headers[0], '403') !== false) {
                    echo "❌ Forbidden (403) - Problema de permisos";
                } elseif ($headers && strpos($headers[0], '404') !== false) {
                    echo "❌ Not Found (404) - Archivo no encontrado";
                } else {
                    echo "❌ Error de acceso";
                }
                echo "</p>";
                
                // Mostrar la imagen si es accesible
                if ($headers && strpos($headers[0], '200') !== false) {
                    echo "<img src='$imageUrl' style='max-width: 200px; max-height: 200px; border: 1px solid #ccc;' alt='{$item['title']}'>";
                }
            }
            echo "</div>";
        }
        
    } else {
        echo "<p>No hay items en la base de datos.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error de conexión a BD: " . $e->getMessage() . "</p>";
}

echo "<h2>🔧 Soluciones</h2>";
echo "<ol>";
echo "<li><strong>Si aparece 403 Forbidden:</strong>";
echo "<ul>";
echo "<li>Ejecuta: <code>fix_images_complete.bat</code></li>";
echo "<li>Verifica que el archivo .htaccess esté correcto</li>";
echo "<li>Reinicia el servidor web (Apache)</li>";
echo "</ul></li>";
echo "<li><strong>Si aparece 404 Not Found:</strong>";
echo "<ul>";
echo "<li>Verifica que el enlace simbólico existe: <code>php artisan storage:link</code></li>";
echo "<li>Verifica que los archivos existen en storage/app/public/images/</li>";
echo "</ul></li>";
echo "</ol>";

echo "<hr>";
echo "<p><em>Prueba de acceso a imágenes</em></p>";
?> 