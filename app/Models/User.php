<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }

    // Relasi 1-1 profil mentor
    public function profilMentor(): HasOne
    {
        return $this->hasOne(ProfilMentor::class, 'user_id');
    }

    // Materi yang dibuat (sebagai mentor)
    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'mentor_id');
    }

    // Latihan yang dilakukan (sebagai peserta)
    public function latihan(): HasMany
    {
        return $this->hasMany(Latihan::class, 'peserta_id');
    }

    // Feedback yang diberikan mentor
    public function feedbackDiberikan(): HasMany
    {
        return $this->hasMany(Feedback::class, 'mentor_id');
    }

    // Sesi VIP (sebagai mentor)
    public function sesiVipMentor(): HasMany
    {
        return $this->hasMany(SesiVip::class, 'mentor_id');
    }

    // Sesi VIP (sebagai peserta)
    public function sesiVipPeserta(): HasMany
    {
        return $this->hasMany(SesiVip::class, 'peserta_id');
    }

    // Target mingguan (sebagai peserta)
    public function targetMingguan(): HasMany
    {
        return $this->hasMany(TargetMingguan::class, 'peserta_id');
    }

    // Pengajuan mentor (sebagai peserta)
    public function pengajuanSaya(): HasMany
    {
        return $this->hasMany(PengajuanMentor::class, 'peserta_id');
    }

    // Pengajuan masuk (sebagai mentor)
    public function pengajuanMasuk(): HasMany
    {
        return $this->hasMany(PengajuanMentor::class, 'mentor_id');
    }

    // BelongsToMany melalui pengajuan_mentor:
    // Sebagai peserta, mentor-mentor yang diajukan
    public function mentor(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengajuan_mentor', 'peserta_id', 'mentor_id')
                    ->withPivot('id', 'status', 'tanggal_pengajuan')
                    ->withTimestamps();
    }

    // Sebagai mentor, murid/peserta yang mengajukan
    public function murid(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengajuan_mentor', 'mentor_id', 'peserta_id')
                    ->withPivot('id', 'status', 'tanggal_pengajuan')
                    ->withTimestamps();
    }

    // Ulasan yang diberikan (sebagai peserta)
    public function ulasanDiberikan(): HasMany
    {
        return $this->hasMany(UlasanMentor::class, 'peserta_id');
    }

    // Ulasan yang diterima (sebagai mentor)
    public function ulasanDiterima(): HasMany
    {
        return $this->hasMany(UlasanMentor::class, 'mentor_id');
    }

    // BelongsToMany melalui ulasan_mentor
    public function mentorDiulas(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ulasan_mentor', 'peserta_id', 'mentor_id')
                    ->withPivot('id', 'rating', 'komentar')
                    ->withTimestamps();
    }

    public function pengulas(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ulasan_mentor', 'mentor_id', 'peserta_id')
                    ->withPivot('id', 'rating', 'komentar')
                    ->withTimestamps();
    }
}
