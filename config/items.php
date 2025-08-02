<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración de Items
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar las opciones específicas para la gestión de items
    | con imágenes.
    |
    */

    // Tipos de imagen permitidos
    'allowed_image_types' => [
        'image/jpeg',
        'image/jpg', 
        'image/png',
        'image/webp',
    ],

    // Extensiones de archivo permitidas
    'allowed_extensions' => [
        'jpg',
        'jpeg',
        'png',
        'webp',
    ],

    // Tamaño máximo de archivo en bytes (5MB)
    'max_file_size' => 5 * 1024 * 1024,

    // Directorio donde se almacenan las imágenes
    'storage_path' => 'public/images',

    // Configuración de preview de imágenes
    'preview' => [
        'max_width' => 300,
        'max_height' => 300,
    ],

    // Configuración de validación
    'validation' => [
        'title' => [
            'max_length' => 255,
        ],
    ],
]; 