<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateImageUpload
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            // Validar tamaño
            $maxSize = config('items.max_file_size', 5 * 1024 * 1024);
            if ($file->getSize() > $maxSize) {
                return redirect()->back()
                    ->withErrors(['image' => 'El archivo es demasiado grande. El tamaño máximo es 5MB.'])
                    ->withInput();
            }

            // Validar tipo MIME real
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file->getPathname());
            finfo_close($finfo);

            $allowedTypes = config('items.allowed_image_types', [
                'image/jpeg',
                'image/jpg',
                'image/png',
                'image/webp',
            ]);

            if (!in_array($mimeType, $allowedTypes)) {
                return redirect()->back()
                    ->withErrors(['image' => 'El archivo no es una imagen válida.'])
                    ->withInput();
            }
        }

        return $next($request);
    }
} 