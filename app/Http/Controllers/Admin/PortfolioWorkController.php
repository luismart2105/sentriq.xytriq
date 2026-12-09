<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\PortfolioWork;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PortfolioWorkController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio.index', [
            'works' => PortfolioWork::with('category')->withCount('media')->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new PortfolioWork);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->update($request, new PortfolioWork);
    }

    public function edit(PortfolioWork $work): View
    {
        return $this->form($work->load('media'));
    }

    public function update(Request $request, PortfolioWork $work): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['required', 'string', 'max:1200'],
            'portfolio_category_id' => ['required', 'integer', 'exists:portfolio_categories,id'],
            'is_published' => ['required', 'boolean'],
            'uploads' => ['sometimes', 'array', 'max:4'],
            'uploads.*' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm', 'max:25600'],
            'remove_media' => ['sometimes', 'array', 'max:20'],
            'remove_media.*' => ['required', 'integer', 'distinct', Rule::exists('portfolio_media', 'id')->where('portfolio_work_id', $work->id)],
        ], [
            'title.required' => 'Escribe el título del trabajo.',
            'title.max' => 'El título puede tener hasta 140 caracteres.',
            'description.required' => 'Escribe una descripción del trabajo.',
            'description.max' => 'La descripción puede tener hasta 1200 caracteres.',
            'portfolio_category_id.required' => 'Selecciona una categoría.',
            'portfolio_category_id.exists' => 'La categoría seleccionada ya no existe.',
            'uploads.max' => 'Puedes subir hasta 4 archivos por guardado.',
            'uploads.*.mimetypes' => 'Selecciona una imagen JPG, PNG o WebP, o un video MP4 o WebM.',
            'uploads.*.max' => 'Cada archivo puede pesar hasta 25 MB.',
            'uploads.*.uploaded' => 'No se pudo recibir el archivo. Comprueba su tamaño e inténtalo de nuevo.',
            'remove_media.*.exists' => 'Uno de los archivos seleccionados ya no está disponible en este trabajo.',
        ]);

        $disk = Storage::disk('local');
        $newMedia = [];

        try {
            foreach ($data['uploads'] ?? [] as $file) {
                $mimeType = $file->getMimeType();
                $path = $file->store('portfolio', 'local');

                if ($path === false) {
                    throw new RuntimeException('No se pudo guardar un archivo del portafolio.');
                }

                $newMedia[] = ['path' => $path, 'mime_type' => $mimeType];
            }

            $removedPaths = DB::transaction(function () use ($work, $data, $newMedia): array {
                $work = $work->exists ? PortfolioWork::lockForUpdate()->findOrFail($work->id) : $work;
                $removedMedia = $work->media()->whereIn('id', $data['remove_media'] ?? []);
                $remaining = ($work->exists ? $work->media()->count() - $removedMedia->count() : 0) + count($newMedia);

                if ($remaining > 20 || ($data['is_published'] && $remaining === 0)) {
                    throw ValidationException::withMessages([
                        'uploads' => $remaining > 20
                            ? 'Cada trabajo admite hasta 20 archivos.'
                            : 'Agrega una foto o un video antes de publicar el trabajo.',
                    ]);
                }

                $work->fill($data)->save();
                $removedPaths = $removedMedia->pluck('path')->all();
                $removedMedia->delete();
                $work->media()->createMany($newMedia);

                return $removedPaths;
            });
        } catch (Throwable $exception) {
            $disk->delete(array_column($newMedia, 'path'));

            throw $exception;
        }

        $disk->delete($removedPaths);

        return redirect()->route('admin.portfolio.edit', $work)->with('status', 'Trabajo guardado.');
    }

    public function destroy(PortfolioWork $work): RedirectResponse
    {
        $paths = DB::transaction(function () use ($work): array {
            $lockedWork = PortfolioWork::lockForUpdate()->findOrFail($work->id);
            $paths = $lockedWork->media()->pluck('path')->all();
            $lockedWork->delete();

            return $paths;
        });

        Storage::disk('local')->delete($paths);

        return redirect()->route('admin.portfolio.index')->with('status', 'Trabajo eliminado.');
    }

    private function form(PortfolioWork $work): View
    {
        return view('admin.portfolio.form', [
            'work' => $work,
            'categories' => PortfolioCategory::orderBy('name')->get(),
        ]);
    }
}
