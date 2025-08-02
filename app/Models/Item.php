<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image_filename',
    ];

    /**
     * Get the image path attribute
     */
    public function getImagePathAttribute()
    {
        return storage_path('app/public/images/' . $this->image_filename);
    }

    /**
     * Get the image URL attribute
     */
    public function getImageUrlAttribute()
    {
        // Construir la URL correcta incluyendo /public
        return asset('storage/images/' . $this->image_filename);
    }

    /**
     * Check if the image file exists
     */
    public function getImageExistsAttribute()
    {
        return file_exists($this->image_path);
    }

    /**
     * Get image file size in KB
     */
    public function getImageSizeAttribute()
    {
        if ($this->image_exists) {
            return round(filesize($this->image_path) / 1024, 2);
        }
        return 0;
    }
} 