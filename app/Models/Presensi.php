<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shift_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'terlambat_menit',
        'metode_masuk',
        'metode_pulang',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'terlambat_menit' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    /**
     * Format durasi kerja (misal: "8j 45m") jika jam_masuk dan jam_pulang sudah terisi.
     */
    public function getDurasiKerjaAttribute(): string
    {
        if (! $this->jam_masuk || ! $this->jam_pulang) {
            return '-';
        }

        $masuk = Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_masuk);
        $pulang = Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_pulang);

        if ($pulang->lessThan($masuk)) {
            $pulang->addDay();
        }

        $totalMenit = $masuk->diffInMinutes($pulang);
        $jam = intdiv($totalMenit, 60);
        $menit = $totalMenit % 60;

        return "{$jam}j {$menit}m";
    }
}
