<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SesiVip extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sesi_vip';

    protected $fillable = [
        'peserta_id',
        'mentor_id',
        'tarif',
        'jadwal_sesi',
        'status',
        'link_meeting',
        'catatan_peserta',
        'bukti_bayar',
    ];

    protected $casts = [
        'jadwal_sesi' => 'datetime',
        'tarif' => 'integer',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }
}
