<?php
/**
 * Script para verificar URLs de imágenes
 * Accede a: http://localhost/crud-imagenes/tests/test_urls.php
 */

echo "<h1>🔗 Verificación de URLs de Imágenes</h1>";

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=crud_imagenes", "root", "");
    
    // Obtener items
    $stmt = $pdo->query("SELECT id, title, image_filename FROM items ORDER BY id");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($items) > 0) {
        echo "<h2>📋 Items en la Base de Datos</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>ID</th>";
        echo "<th>Título</th>";
        echo "<th>Archivo</th>";
        echo "<th>URL Generada</th>";
        echo "<th>Archivo Existe</th>";
        echo "<th>Test URL</th>";
        echo "</tr>";
        
        foreach ($items as $item) {
            $imagePath = 'storage/app/public/images/' . $item['image_filename'];
            $imageUrl = 'http://localhost/crud-imagenes/storage/images/' . $item['image_filename'];
            $fileExists = file_exists($imagePath);
            
            echo "<tr>";
            echo "<td>{$item['id']}</td>";
            echo "<td>{$item['title']}</td>";
            echo "<td>{$item['image_filename']}</td>";
            echo "<td><code>$imageUrl</code></td>";
            echo "<td>" . ($fileExists ? "✅ Sí" : "❌ No") . "</td>";
            echo "<td>";
            if ($fileExists) {
                echo "<a href='$imageUrl' target='_blank'>🔗 Probar URL</a>";
            } else {
                echo "❌ Archivo no encontrado";
            }
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h2>🔍 Información Adicional</h2>";
        echo "<ul>";
        echo "<li><strong>APP_URL actual:</strong> " . (getenv('APP_URL') ?: 'No configurado') . "</li>";
        echo "<li><strong>Directorio de imágenes:</strong> " . realpath('storage/app/public/images') . "</li>";
        echo "<li><strong>Enlace simbólico:</strong> " . (is_link('public/storage') ? "✅ Existe" : "❌ No existe") . "</li>";
        echo "</ul>";
        
    } else {
        echo "<p>No hay items en la base de datos.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error de conexión a BD: " . $e->getMessage() . "</p>";
}

echo "<h2>📝 Comandos para Solucionar</h2>";
echo "<ol>";
echo "<li>Ejecuta: <code>fix_app_url.bat</code></li>";
echo "<li>Verifica que el enlace simbólico existe: <code>php artisan storage:link</code></li>";
echo "<li>Limpia el cache: <code>php artisan config:clear</code></li>";
echo "<li>Recarga la página de la aplicación</li>";
echo "</ol>";

echo "<hr>";
echo "<p><em>Script de verificación de URLs</em></p>";
?> 