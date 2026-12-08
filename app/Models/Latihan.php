<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Latihan extends Model
{
    use HasFactory;

    protected $table = 'latihan';

    protected $fillable = [
        'peserta_id',
        'materi_id',
        'durasi_detik',
        'transkrip',
        'audio_rekaman',
        'sumber',
        'skor',
        'kelebihan',
        'saran',
    ];

    protected $casts = [
        'saran' => 'array',
        'skor' => 'integer',
        'durasi_detik' => 'integer',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(Materi::class, 'materi_id')->withTrashed();
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class, 'latihan_id');
    }
}
