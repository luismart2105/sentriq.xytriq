<?php

namespace App\Http\Controllers;

use App\Models\PortfolioMedia;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioMediaController extends Controller
{
    public function show(PortfolioMedia $media): BinaryFileResponse
    {
        abort_unless($media->work()->where('is_published', true)->exists(), 404);

        return $this->file($media);
    }

    public function preview(PortfolioMedia $media): BinaryFileResponse
    {
        return $this->file($media);
    }

    private function file(PortfolioMedia $media): BinaryFileResponse
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($media->path), 404);

        return response()->file($disk->path($media->path), [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
