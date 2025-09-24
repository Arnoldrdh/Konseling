<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonselorRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alasan',
        'status',
        'berkas_pendukung',
    ];

    // Relasi ke user yang mengajukan permintaan
    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function getValidStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
        ];
    }

}
