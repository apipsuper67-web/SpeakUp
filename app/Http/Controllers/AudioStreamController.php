<?php

namespace App\Http\Controllers;

use App\Models\Latihan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AudioStreamController extends Controller
{
    public function show(Latihan $latihan): BinaryFileResponse
    {
        $latihan->loadMissing(['materi' => fn ($q) => $q->withTrashed()]);
        $userId = Auth::id();

        $isOwner = $latihan->peserta_id === $userId;
        $isMentor = $latihan->materi && $latihan->materi->mentor_id === $userId;

        if (! $isOwner && ! $isMentor) {
            abort(403, 'Anda tidak memiliki izin mengakses rekaman ini.');
        }

        if (! $latihan->audio_rekaman || str_contains($latihan->audio_rekaman, '..')) {
            abort(404);
        }

        // Prioritaskan disk privat 'local', dengan fallback aman ke 'public' untuk file lama
        if (Storage::disk('local')->exists($latihan->audio_rekaman)) {
            $path = Storage::disk('local')->path($latihan->audio_rekaman);
            $mime = Storage::disk('local')->mimeType($latihan->audio_rekaman) ?: 'audio/webm';
        } elseif (Storage::disk('public')->exists($latihan->audio_rekaman)) {
            $path = Storage::disk('public')->path($latihan->audio_rekaman);
            $mime = Storage::disk('public')->mimeType($latihan->audio_rekaman) ?: 'audio/webm';
        } else {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
