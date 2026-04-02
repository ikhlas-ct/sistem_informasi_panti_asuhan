<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'panti_asuhan_id',
        'donatur_id',
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function pantiAsuhan(): BelongsTo
    {
        return $this->belongsTo(PantiAsuhan::class);
    }

    public function donatur(): BelongsTo
    {
        return $this->belongsTo(Donatur::class);
    }

    // ── Helper Role ──────────────────────────────────────

    public function isAdminDinsos(): bool
    {
        return $this->role === 'admin_dinsos';
    }

    public function isAdminPanti(): bool
    {
        return $this->role === 'admin_panti';
    }

    public function isDonatur(): bool
    {
        return $this->role === 'donatur';
    }

    public function canKonfirmasiDonasi(): bool
    {
        // admin dinsos dan admin panti boleh konfirmasi
        return in_array($this->role, ['admin_dinsos', 'admin_panti']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin_dinsos' => 'Admin Dinas Sosial',
            'admin_panti'  => 'Admin Panti Asuhan',
            'donatur'      => 'Donatur',
            default        => '-',
        };
    }
}
