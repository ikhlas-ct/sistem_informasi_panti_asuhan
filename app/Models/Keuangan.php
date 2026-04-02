<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keuangan extends Model
{
    use SoftDeletes;

    protected $table = 'keuangan';

    protected $fillable = [
        'panti_asuhan_id',
        'jenis',
        'kategori',
        'keterangan',
        'nominal',
        'tanggal',
        'donasi_id',
        'bukti',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    public function donasi(): BelongsTo
    {
        return $this->belongsTo(Donasi::class);
    }

    // ── Scope ────────────────────────────────────────────

    public function scopePemasukan($query)
    {
        return $query->where('jenis', 'pemasukan');
    }

    public function scopePengeluaran($query)
    {
        return $query->where('jenis', 'pengeluaran');
    }

    public function scopePeriode($query, string $bulan, string $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
    }

    // ── Accessor ────────────────────────────────────────

    public function getNominalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}
