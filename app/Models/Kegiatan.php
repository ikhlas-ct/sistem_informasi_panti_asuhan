<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    use SoftDeletes;

    protected $table = 'kegiatan';

    protected $fillable = [
        'panti_asuhan_id',
        'nama_kegiatan',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'status',
        'jumlah_peserta',
        'penanggung_jawab',
        'dokumentasi',
        'catatan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    // ── Scope ────────────────────────────────────────────

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    public function scopeDirencanakan($query)
    {
        return $query->where('status', 'direncanakan');
    }

    // ── Accessor ────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'direncanakan' => 'Direncanakan',
            'berlangsung'  => 'Berlangsung',
            'selesai'      => 'Selesai',
            'dibatalkan'   => 'Dibatalkan',
            default        => '-',
        };
    }

    public function getDurasiAttribute(): string
    {
        if (!$this->tanggal_selesai) return '1 hari';
        $diff = $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
        return $diff . ' hari';
    }
}
