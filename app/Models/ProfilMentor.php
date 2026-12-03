<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilMentor extends Model
{
    use HasFactory;

    protected $table = 'profil_mentor';

    protected $fillable = [
        'user_id',
        'foto',
        'bidang_keahlian',
        'pengalaman_tahun',
        'pendidikan',
        'bio',
        'kuota_maks',
        'no_wa',
        'tarif_vip',
        'link_zoom_vip',
        'jadwal_vip',
        'foto_qris',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
