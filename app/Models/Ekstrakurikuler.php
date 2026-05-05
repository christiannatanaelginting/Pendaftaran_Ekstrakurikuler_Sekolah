<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Registration;

class Ekstrakurikuler extends Model
{
    protected $fillable = [
        'name', 'description', 'category', 'schedule_day', 'level', 'quota'
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}

