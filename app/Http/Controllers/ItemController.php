<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::orderBy('created_at', 'desc')->get();
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'required|file|mimes:jpeg,jpg,png,webp|max:5120', // 5MB max
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede tener más de 255 caracteres.',
            'image.required' => 'La imagen es obligatoria.',
            'image.mimes' => 'La imagen debe ser JPEG, PNG o WEBP.',
            'image.max' => 'La imagen no puede ser mayor a 5MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Validate real MIME type
            $file = $request->file('image');
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file->getPathname());
            finfo_close($finfo);

            $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($mimeType, $allowedMimes)) {
                return redirect()->back()
                    ->withErrors(['image' => 'El archivo no es una imagen válida.'])
                    ->withInput();
            }

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            // Ensure storage directory exists
            $storagePath = 'public/images';
            if (!Storage::disk('public')->exists('images')) {
                Storage::disk('public')->makeDirectory('images');
            }

            // Store the file using public disk
            $path = Storage::disk('public')->putFileAs('images', $file, $filename);

            // Verify file was stored
            if (!Storage::disk('public')->exists($path)) {
                throw new \Exception('No se pudo almacenar el archivo.');
            }

            // Create the item
            $item = Item::create([
                'title' => e($request->title),
                'image_filename' => $filename,
            ]);

            // Log successful creation
            \Log::info('Item created successfully', [
                'id' => $item->id,
                'title' => $item->title,
                'filename' => $filename,
                'path' => $path
            ]);

            return redirect()->route('items.index')
                ->with('success', 'Item creado exitosamente.');

        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error creating item: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'Error al crear el item. Inténtalo de nuevo.'])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'image' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:5120',
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede tener más de 255 caracteres.',
            'image.mimes' => 'La imagen debe ser JPEG, PNG o WEBP.',
            'image.max' => 'La imagen no puede ser mayor a 5MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = [
                'title' => e($request->title),
            ];

            // Handle image replacement
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                
                // Validate real MIME type
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file->getPathname());
                finfo_close($finfo);

                $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!in_array($mimeType, $allowedMimes)) {
                    return redirect()->back()
                        ->withErrors(['image' => 'El archivo no es una imagen válida.'])
                        ->withInput();
                }

                // Generate unique filename
                $extension = $file->getClientOriginalExtension();
                $filename = bin2hex(random_bytes(16)) . '.' . $extension;

                // Ensure storage directory exists
                $storagePath = 'public/images';
                if (!Storage::disk('public')->exists('images')) {
                    Storage::disk('public')->makeDirectory('images');
                }

                // Store the new file using public disk
                $path = Storage::disk('public')->putFileAs('images', $file, $filename);

                // Verify file was stored
                if (!Storage::disk('public')->exists($path)) {
                    throw new \Exception('No se pudo almacenar el archivo.');
                }

                // Delete old image only if new one was uploaded successfully
                if (Storage::disk('public')->exists('images/' . $item->image_filename)) {
                    Storage::disk('public')->delete('images/' . $item->image_filename);
                }

                $data['image_filename'] = $filename;
            }

            $item->update($data);

            // Log successful update
            \Log::info('Item updated successfully', [
                'id' => $item->id,
                'title' => $item->title,
                'filename' => $item->image_filename
            ]);

            return redirect()->route('items.index')
                ->with('success', 'Item actualizado exitosamente.');

        } catch (\Exception $e) {
            \Log::error('Error updating item: ' . $e->getMessage(), [
                'item_id' => $item->id,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'Error al actualizar el item. Inténtalo de nuevo.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        try {
            // Delete the image file
            if (Storage::disk('public')->exists('images/' . $item->image_filename)) {
                Storage::disk('public')->delete('images/' . $item->image_filename);
            }

            // Delete the database record
            $item->delete();

            // Log successful deletion
            \Log::info('Item deleted successfully', [
                'id' => $item->id,
                'title' => $item->title,
                'filename' => $item->image_filename
            ]);

            return redirect()->route('items.index')
                ->with('success', 'Item eliminado exitosamente.');

        } catch (\Exception $e) {
            \Log::error('Error deleting item: ' . $e->getMessage(), [
                'item_id' => $item->id,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->back()
                ->withErrors(['error' => 'Error al eliminar el item. Inténtalo de nuevo.']);
        }
    }
} 