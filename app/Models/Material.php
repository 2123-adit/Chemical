<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'material_code',
        'description',
        'tanggal_masuk',
        'tanggal_keluar',
        'uom',
        'expired',
        'storage_bin',
        'user_name',
        'dept',
        'created_by',
        'created_by_role',
        'qr_code_path',
        'last_modified',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
            'expired' => 'date',
            'last_modified' => 'datetime',
        ];
    }

    /**
     * User who created this material
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if material is expired
     */
    public function isExpired(): bool
    {
        return $this->expired->isPast();
    }

    /**
     * Check if material expires soon (within 7 days)
     */
    public function expiresSoon(): bool
    {
        return $this->expired->isFuture() && $this->expired->diffInDays(now()) <= 7;
    }

    /**
     * Get QR code URL
     */
    public function getQrCodeUrlAttribute(): ?string
    {
        return $this->qr_code_path ? asset('storage/' . $this->qr_code_path) : null;
    }

    /**
     * Scope for materials expiring soon
     */
    public function scopeExpiringSoon($query)
    {
        return $query->whereBetween('expired', [now(), now()->addDays(7)]);
    }

    /**
     * Scope for materials by department
     */
    public function scopeByDepartment($query, $dept)
    {
        return $query->where('dept', $dept);
    }

    /**
     * Update last modified timestamp
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($material) {
            $material->last_modified = now();
        });
    }
}
