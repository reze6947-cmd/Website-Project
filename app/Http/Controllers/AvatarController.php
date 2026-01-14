<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AvatarController extends Controller
{
    /**
     * Serve avatar files from storage/public/avatars safely.
     */
    public function show(Request $request, $file)
    {
        // allow only safe filenames (no path traversal), permit spaces in filenames encoded in URLs
        if (!preg_match('/^[A-Za-z0-9_\-\.\s]+$/', $file)) {
            abort(404);
        }

        // Try known public folders where profile images and branding are stored
        $candidates = [
            'avatars/' . $file,
            'branding/' . $file,
        ];

        $path = null;
        foreach ($candidates as $candidate) {
            if (Storage::disk('public')->exists($candidate)) {
                $path = $candidate;
                break;
            }
        }

        if (! $path) {
            abort(404);
        }

        // Ensure we only serve image files (allow PNG for transparent logos, JPG, WEBP, SVG)
        $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        if (! str_starts_with($mime, 'image/')) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);
        // Return file with proper headers
        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
