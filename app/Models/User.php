<?php

namespace App\Models;
<<<<<<< HEAD

=======
>>>>>>> e31cd34d6f0d542d08967ee8e9143ea2d9a2852a
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

<<<<<<< HEAD
=======
    public function registrations()
    {
        return $this->hasMany(\App\Models\Registration::class);
    }

>>>>>>> e31cd34d6f0d542d08967ee8e9143ea2d9a2852a
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
<<<<<<< HEAD
}
=======

    public function role()
    {
        return $this->belongsTo(\App\Models\Role::class);
    }
}

>>>>>>> e31cd34d6f0d542d08967ee8e9143ea2d9a2852a
