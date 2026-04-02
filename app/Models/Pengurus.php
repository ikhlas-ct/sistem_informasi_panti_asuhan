<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use SoftDeletes;

    protected $table = 'pengurus';

    protected $fillable = [
        'panti_asuhan_id',
        'nama',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'no_telp',
        'email',
        'alamat',
        'jabatan',
        'pendidikan_terakhir',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    // ── Accessor ────────────────────────────────────────

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir?->age ?? 0;
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}
