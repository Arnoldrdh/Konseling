<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'usia',
        'deskripsi',
        'password',
        'role',
        'photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is konselor
     */
    public function isKonselor(): bool
    {
        return $this->role === 'konselor';
    }

    /**
     * Check if user is regular user
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Get counseling sessions as user
     */
    public function counselingSessions(): HasMany
    {
        return $this->hasMany(CounselingSchedule::class, 'user_id');
    }

    /**
     * Get counseling sessions as konselor
     */
    public function konselorSessions(): HasMany
    {
        return $this->hasMany(CounselingSchedule::class, 'konselor_id');
    }

    /**
     * Get photo URL
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset($this->photo_path); // ✅ TANPA 'storage/'
        }

        // Default avatar berdasarkan role
        $defaultAvatars = [
            'admin' => 'images/default-admin.png',
            'konselor' => 'images/default-konselor.png',
            'user' => 'images/default-user.png',
        ];

        return asset($defaultAvatars[$this->role] ?? 'images/default-user.png');
    }


    /**
     * Get role display name
     */
    public function getRoleDisplayAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrator',
            'konselor' => 'Konselor',
            'user' => 'User',
            default => 'Unknown'
        };
    }

    // User sebagai pengaju permintaan konselor
    public function konselorRequest()
    {
        return $this->hasOne(KonselorRequest::class);
    }

    // User sebagai admin yang mereview permintaan
    public function reviewedKonselorRequests()
    {
        return $this->hasMany(KonselorRequest::class, 'reviewed_by');
    }

}