<?php
/**
 * Script final para verificar que las imágenes funcionen
 * Accede a: http://localhost/crud-imagenes/tests/final_test.php
 */

echo "<h1>🎯 Test Final de Imágenes</h1>";

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=crud_imagenes", "root", "");
    $stmt = $pdo->query("SELECT id, title, image_filename FROM items ORDER BY id");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($items) > 0) {
        echo "<h2>📋 Verificación Final</h2>";
        
        foreach ($items as $item) {
            $filePath = 'storage/app/public/images/' . $item['image_filename'];
            $fileExists = file_exists($filePath);
            $imageUrl = 'http://localhost/crud-imagenes/public/storage/images/' . $item['image_filename'];
            
            echo "<div style='border: 2px solid #ccc; padding: 15px; margin: 15px 0; border-radius: 8px;'>";
            echo "<h3>📸 {$item['title']}</h3>";
            echo "<p><strong>Archivo:</strong> {$item['image_filename']}</p>";
            echo "<p><strong>Existe en disco:</strong> " . ($fileExists ? "✅ Sí" : "❌ No") . "</p>";
            echo "<p><strong>URL:</strong> <a href='$imageUrl' target='_blank'>$imageUrl</a></p>";
            
            if ($fileExists) {
                echo "<p><strong>Acceso web:</strong> ";
                $headers = @get_headers($imageUrl);
                if ($headers && strpos($headers[0], '200') !== false) {
                    echo "✅ Accesible (200 OK)";
                    echo "</p>";
                    echo "<img src='$imageUrl' style='max-width: 300px; max-height: 300px; border: 2px solid #4CAF50; border-radius: 8px;' alt='{$item['title']}'>";
                } elseif ($headers && strpos($headers[0], '403') !== false) {
                    echo "❌ Forbidden (403) - Problema de permisos";
                    echo "</p>";
                } elseif ($headers && strpos($headers[0], '404') !== false) {
                    echo "❌ Not Found (404) - Archivo no encontrado";
                    echo "</p>";
                } else {
                    echo "❌ Error de acceso";
                    echo "</p>";
                }
            }
            echo "</div>";
        }
        
        echo "<h2>🎉 Estado Final</h2>";
        $allWorking = true;
        foreach ($items as $item) {
            $filePath = 'storage/app/public/images/' . $item['image_filename'];
            $fileExists = file_exists($filePath);
            $imageUrl = 'http://localhost/crud-imagenes/public/storage/images/' . $item['image_filename'];
            
            if ($fileExists) {
                $headers = @get_headers($imageUrl);
                if (!($headers && strpos($headers[0], '200') !== false)) {
                    $allWorking = false;
                }
            } else {
                $allWorking = false;
            }
        }
        
        if ($allWorking) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb;'>";
            echo "<h3>✅ ¡Todas las imágenes funcionan correctamente!</h3>";
            echo "<p>Las imágenes se muestran correctamente en la aplicación.</p>";
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; border: 1px solid #f5c6cb;'>";
            echo "<h3>❌ Algunas imágenes no funcionan</h3>";
            echo "<p>Revisa los problemas individuales arriba.</p>";
            echo "</div>";
        }
        
    } else {
        echo "<p>No hay items en la base de datos.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error de conexión a BD: " . $e->getMessage() . "</p>";
}

echo "<h2>🔧 Comandos Útiles</h2>";
echo "<ul>";
echo "<li><strong>Limpiar cache:</strong> <code>clear_cache.bat</code></li>";
echo "<li><strong>Verificar aplicación:</strong> <a href='http://localhost/crud-imagenes/public' target='_blank'>http://localhost/crud-imagenes/public</a></li>";
echo "<li><strong>Crear nuevo item:</strong> Accede a la aplicación y crea un nuevo item</li>";
echo "</ul>";

echo "<hr>";
echo "<p><em>Test final de imágenes - CRUD de Items</em></p>";
?> 