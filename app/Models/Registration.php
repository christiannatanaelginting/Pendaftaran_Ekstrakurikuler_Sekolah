<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Ekstrakurikuler;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ekstrakurikuler_id',
        'level',
        'status',
    ];

    /**
     * Relasi ke model User (santri yang mendaftar)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Ekstrakurikuler
     */
    public function ekstrakurikuler()
    {
        return $this->belongsTo(Ekstrakurikuler::class);
    }

    /**
     * Scope untuk pendaftaran oleh user tertentu
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
