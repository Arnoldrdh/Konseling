<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class CounselingSchedule extends Model
{
    use HasFactory;

    protected $table = 'counseling_schedule';

    protected $fillable = [
        'user_id',
        'konselor_id',
        'waktu_mulai',
        'waktu_selesai',
        'topik',
        'status',
        'media',
        'testimoni',
        'rating',
        'testimoni_at',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'testimoni_at' => 'datetime',
        'rating' => 'integer',
    ];

    /**
     * Get the user that owns the counseling session
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the konselor for this session
     */
    public function konselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'konselor_id');
    }

    /**
     * Get status display name
     */
    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'completed' => 'Selesai',
            'canceled' => 'Dibatalkan',
            default => 'Unknown'
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'completed' => 'green',
            'canceled' => 'red',
            default => 'gray'
        };
    }

    /**
     * Get duration in minutes
     */
    public function getDurationAttribute(): int
    {
        return $this->waktu_mulai->diffInMinutes($this->waktu_selesai);
    }

    /**
     * Get formatted time range
     */
    public function getTimeRangeAttribute(): string
    {
        return $this->waktu_mulai->format('H:i') . ' - ' . $this->waktu_selesai->format('H:i');
    }

    /**
     * Get formatted date
     */
    public function getDateAttribute(): string
    {
        return $this->waktu_mulai->format('d M Y');
    }

    /**
     * Check if session is upcoming
     */
    public function isUpcoming(): bool
    {
        return $this->waktu_mulai > now() && in_array($this->status, ['pending', 'confirmed']);
    }

    /**
     * Check if session is past
     */
    public function isPast(): bool
    {
        return $this->waktu_selesai < now();
    }

    /**
     * Check if session is active now
     */
    public function isActive(): bool
    {
        $now = now();
        return $this->waktu_mulai <= $now && $this->waktu_selesai >= $now && $this->status === 'confirmed';
    }

    /**
     * Scope for pending sessions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for confirmed sessions
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope for completed sessions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for upcoming sessions
     */
    public function scopeUpcoming($query)
    {
        return $query->where('waktu_mulai', '>', now())
                    ->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Scope for today's sessions
     */
    public function scopeToday($query)
    {
        return $query->whereDate('waktu_mulai', today());
    }
}
