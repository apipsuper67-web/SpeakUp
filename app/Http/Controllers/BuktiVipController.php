<?php

namespace App\Http\Controllers;

use App\Models\SesiVip;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BuktiVipController extends Controller
{
    public function show(SesiVip $sesiVip): BinaryFileResponse
    {
        $userId = Auth::id();

        if ($sesiVip->peserta_id !== $userId && $sesiVip->mentor_id !== $userId) {
            abort(403, 'Anda tidak memiliki izin melihat bukti pembayaran ini.');
        }

        if (! $sesiVip->bukti_bayar) {
            abort(404);
        }

        if (Storage::disk('local')->exists($sesiVip->bukti_bayar)) {
            $path = Storage::disk('local')->path($sesiVip->bukti_bayar);
        } elseif (Storage::disk('public')->exists($sesiVip->bukti_bayar)) {
            $path = Storage::disk('public')->path($sesiVip->bukti_bayar);
        } else {
            abort(404);
        }

        return response()->file($path);
    }
}
