<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PhotoController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $photos = Photo::latest()->get();

            return view('photos', compact('photos'));
        } catch (Throwable $exception) {
            $message = 'No se pudo cargar la galería. Inténtalo de nuevo más tarde.';
            Log::error($message, ['exception' => $exception]);
            session()->flash('error', $message);

            return response()->view('errors.storage-unavailable', [], 500);
        }
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            ]);

            $path = $request->file('image')->store('photos', 'public');

            if ($path === false) {
                throw new RuntimeException('Unable to store the uploaded photo.');
            }

            try {
                Photo::create([
                    'title' => $validated['title'],
                    'image_path' => $path,
                ]);
            } catch (Throwable $exception) {
                Storage::disk('public')->delete($path);

                throw $exception;
            }

            return to_route('photos.index')->with('success', 'La imagen se subió correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Unable to upload a photo.', ['exception' => $exception]);

            return to_route('photos.index')->with('error', 'No se pudo subir la imagen. Inténtalo de nuevo.');
        }
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            ]);

            $oldPath = $photo->image_path;
            $newPath = $request->file('image')?->store('photos', 'public');

            if ($request->hasFile('image') && $newPath === false) {
                throw new RuntimeException('Unable to store the replacement photo.');
            }

            try {
                DB::transaction(function () use ($photo, $validated, $newPath): void {
                    $photo->update([
                        'title' => $validated['title'],
                        'image_path' => $newPath ?: $photo->image_path,
                    ]);
                });
            } catch (Throwable $exception) {
                if (is_string($newPath)) {
                    Storage::disk('public')->delete($newPath);
                }

                throw $exception;
            }

            if (is_string($newPath) && $oldPath !== null && ! Storage::disk('public')->delete($oldPath)) {
                throw new RuntimeException('Unable to delete the replaced photo.');
            }

            return to_route('photos.index')->with('success', 'La imagen se actualizó correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Unable to update a photo.', ['photo_id' => $photo->id, 'exception' => $exception]);

            return to_route('photos.index')->with('error', 'No se pudo actualizar la imagen. Inténtalo de nuevo.');
        }
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        try {
            $path = $photo->image_path;

            DB::transaction(function () use ($photo): void {
                $photo->delete();
            });

            if ($path !== null && Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Unable to delete the photo file.');
            }

            return to_route('photos.index')->with('success', 'La imagen se eliminó correctamente.');
        } catch (Throwable $exception) {
            Log::error('Unable to delete a photo.', ['photo_id' => $photo->id, 'exception' => $exception]);

            return to_route('photos.index')->with('error', 'No se pudo eliminar la imagen. Inténtalo de nuevo.');
        }
    }
}
