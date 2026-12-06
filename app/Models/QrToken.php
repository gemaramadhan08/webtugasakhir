<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class QrToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'tipe',
        'expires_at',
        'created_by',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeValid(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('expires_at', '>', now());
    }

    /**
     * Membuat token QR dinamis baru dengan masa berlaku 5 menit.
     */
    public static function generateToken(?int $createdBy = null, string $tipe = 'auto', int $ttlMinutes = 5): self
    {
        return self::create([
            'token' => 'ATELIER-' . strtoupper(Str::random(6)),
            'tipe' => $tipe,
            'expires_at' => now()->addMinutes($ttlMinutes),
            'created_by' => $createdBy,
            'is_active' => true,
        ]);
    }
}
