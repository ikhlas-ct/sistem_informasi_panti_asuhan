<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnakAsuh extends Model
{
    use SoftDeletes;

    protected $table = 'anak_asuh';

    protected $fillable = [
        'panti_asuhan_id',
        'nama',
        'nik',
        'no_kk',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat_asal',
        'asal_daerah',
        'status_yatim',
        'jenis_tinggal',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ortu',
        'no_telp_wali',
        'jenjang_pendidikan',
        'nama_sekolah',
        'kelas',
        'tanggal_masuk',
        'tanggal_keluar',
        'alasan_keluar',
        'foto',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'tanggal_masuk'  => 'date',
        'tanggal_keluar' => 'date',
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

    public function getJenisTinggalLabelAttribute(): string
    {
        return $this->jenis_tinggal === 'dalam' ? 'Dalam Panti' : 'Luar Panti';
    }

    public function getStatusYatimLabelAttribute(): string
    {
        return match ($this->status_yatim) {
            'yatim'       => 'Yatim',
            'piatu'       => 'Piatu',
            'yatim_piatu' => 'Yatim Piatu',
            'dhuafa'      => 'Dhuafa',
            'terlantar'   => 'Terlantar',
            default       => '-',
        };
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }

    // ── Scope ────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeDalam($query)
    {
        return $query->where('jenis_tinggal', 'dalam');
    }

    public function scopeLuar($query)
    {
        return $query->where('jenis_tinggal', 'luar');
    }
}
