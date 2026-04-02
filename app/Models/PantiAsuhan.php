<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PantiAsuhan extends Model
{
    use SoftDeletes;

    protected $table = 'panti_asuhan';

    protected $fillable = [
        'nama_panti',
        'alamat',
        'kelurahan',
        'kecamatan',
        'no_telp',
        'nama_kontak',
        'email',
        'status',
        'keterangan',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function fotoPanti(): HasMany
    {
        return $this->hasMany(FotoPanti::class)->orderBy('urutan');
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class);
    }

    public function anakAsuh(): HasMany
    {
        return $this->hasMany(AnakAsuh::class);
    }

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class);
    }

    public function keuangan(): HasMany
    {
        return $this->hasMany(Keuangan::class);
    }

    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // ── Accessor ────────────────────────────────────────

    public function getTotalAnakDalamAttribute(): int
    {
        return $this->anakAsuh()->where('jenis_tinggal', 'dalam')->where('status', 'aktif')->count();
    }

    public function getTotalAnakLuarAttribute(): int
    {
        return $this->anakAsuh()->where('jenis_tinggal', 'luar')->where('status', 'aktif')->count();
    }

    public function getTotalAnakAttribute(): int
    {
        return $this->anakAsuh()->where('status', 'aktif')->count();
    }

    public function getFotoUtamaAttribute(): ?string
    {
        return $this->fotoPanti()->first()?->foto;
    }
}
