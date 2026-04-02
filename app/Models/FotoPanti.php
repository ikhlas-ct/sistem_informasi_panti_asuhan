<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoPanti extends Model
{
    protected $table = 'foto_panti';

    protected $fillable = [
        'panti_asuhan_id',
        'foto',
        'keterangan',
        'urutan',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    // ── Accessor ────────────────────────────────────────

    public function getFotoUrlAttribute(): string
    {
        return asset('storage/' . $this->foto);
    }
}
