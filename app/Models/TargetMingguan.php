<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetMingguan extends Model
{
    use HasFactory;

    protected $table = 'target_mingguan';

    protected $fillable = [
        'peserta_id',
        'jumlah_sesi',
        'minggu_mulai',
    ];

    protected $casts = [
        'minggu_mulai' => 'date',
        'jumlah_sesi' => 'integer',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peserta_id');
    }
}
