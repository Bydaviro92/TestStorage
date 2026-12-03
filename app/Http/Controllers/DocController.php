<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class DocController extends Controller
{
    public function index(): View|RedirectResponse
    {
        try {
            $docs = Doc::latest()->get();

            return view('docs', compact('docs'));
        } catch (Throwable $exception) {
            $message = 'No se pudo cargar el gestor de documentos. Inténtalo de nuevo más tarde.';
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
                'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            ]);

            $path = $request->file('file')->store('docs', 'public');

            if ($path === false) {
                throw new RuntimeException('Unable to store the uploaded document.');
            }

            try {
                Doc::create([
                    'title' => $validated['title'],
                    'file_path' => $path,
                ]);
            } catch (Throwable $exception) {
                Storage::disk('public')->delete($path);

                throw $exception;
            }

            return to_route('docs.index')->with('success', 'El documento se subió correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Unable to upload a document.', ['exception' => $exception]);

            return to_route('docs.index')->with('error', 'No se pudo subir el documento. Inténtalo de nuevo.');
        }
    }

    public function update(Request $request, Doc $doc): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            ]);

            $oldPath = $doc->file_path;
            $newPath = $request->file('file')?->store('docs', 'public');

            if ($request->hasFile('file') && $newPath === false) {
                throw new RuntimeException('Unable to store the replacement document.');
            }

            try {
                DB::transaction(function () use ($doc, $validated, $newPath): void {
                    $doc->update([
                        'title' => $validated['title'],
                        'file_path' => $newPath ?: $doc->file_path,
                    ]);
                });
            } catch (Throwable $exception) {
                if (is_string($newPath)) {
                    Storage::disk('public')->delete($newPath);
                }

                throw $exception;
            }

            if (is_string($newPath) && ! Storage::disk('public')->delete($oldPath)) {
                throw new RuntimeException('Unable to delete the replaced document.');
            }

            return to_route('docs.index')->with('success', 'El documento se actualizó correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Unable to update a document.', ['doc_id' => $doc->id, 'exception' => $exception]);

            return to_route('docs.index')->with('error', 'No se pudo actualizar el documento. Inténtalo de nuevo.');
        }
    }

    public function destroy(Doc $doc): RedirectResponse
    {
        try {
            $path = $doc->file_path;

            DB::transaction(function () use ($doc): void {
                $doc->delete();
            });

            if (Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('Unable to delete the document file.');
            }

            return to_route('docs.index')->with('success', 'El documento se eliminó correctamente.');
        } catch (Throwable $exception) {
            Log::error('Unable to delete a document.', ['doc_id' => $doc->id, 'exception' => $exception]);

            return to_route('docs.index')->with('error', 'No se pudo eliminar el documento. Inténtalo de nuevo.');
        }
    }
}
