<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Donatur extends Model
{
    use SoftDeletes;

    protected $table = 'donatur';

    protected $fillable = [
        'nama',
        'jenis_donatur',
        'no_telp',
        'email',
        'alamat',
        'foto',
        'status',
        'keterangan',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class);
    }

    // ── Accessor ────────────────────────────────────────

    public function getTotalDonasiUangAttribute(): float
    {
        return $this->donasi()
            ->where('jenis_donasi', 'uang')
            ->where('status', 'diterima')
            ->sum('nominal');
    }

    public function getTotalDonasiAttribute(): int
    {
        return $this->donasi()->where('status', 'diterima')->count();
    }

    public function getJenisDonaturLabelAttribute(): string
    {
        return match ($this->jenis_donatur) {
            'perorangan' => 'Perorangan',
            'organisasi' => 'Organisasi',
            'perusahaan' => 'Perusahaan',
            'pemerintah' => 'Pemerintah',
            default      => '-',
        };
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }
}
