<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Donasi extends Model
{
    use SoftDeletes;

    protected $table = 'donasi';

    protected $fillable = [
        'donatur_id',
        'panti_asuhan_id',
        'jenis_donasi',
        'metode',
        'nominal',
        'bukti_transfer',
        'deskripsi_barang',
        'nama_barang',
        'jumlah_barang',
        'satuan_barang',
        'foto_barang',
        'tanggal_kunjungan',
        'tanggal_donasi',
        'catatan',
        'status',
        'alasan_tolak',
        'dikonfirmasi_oleh',
        'dikonfirmasi_at',
    ];

    protected $casts = [
        'tanggal_donasi'    => 'date',
        'tanggal_kunjungan' => 'date',
        'dikonfirmasi_at'   => 'datetime',
        'nominal'           => 'decimal:2',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function donatur(): BelongsTo
    {
        return $this->belongsTo(Donatur::class);
    }

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    public function dikonfirmasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function keuangan(): HasOne
    {
        return $this->hasOne(Keuangan::class);
    }

    // ── Scope ────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', 'diterima');
    }

    public function scopeOnline($query)
    {
        return $query->where('metode', 'online');
    }

    public function scopeKunjungan($query)
    {
        return $query->where('metode', 'kunjungan');
    }

    // ── Accessor ────────────────────────────────────────

    public function getNominalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->nominal ?? 0, 0, ',', '.');
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode) {
            'online'     => 'Transfer / QRIS',
            'kunjungan'  => 'Kunjungan Langsung',
            default      => '-',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Menunggu Konfirmasi',
            'diterima'  => 'Diterima',
            'ditolak'   => 'Ditolak',
            default     => '-',
        };
    }

    public function getBuktiTransferUrlAttribute(): ?string
    {
        return $this->bukti_transfer
            ? asset('storage/' . $this->bukti_transfer)
            : null;
    }

    public function getFotoBarangUrlAttribute(): ?string
    {
        return $this->foto_barang
            ? asset('storage/' . $this->foto_barang)
            : null;
    }
}
