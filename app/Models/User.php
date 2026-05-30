<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Rol;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [

        'name',
        'apellido',
        'email',
        'password',
        'rol_id',
        'pregunta_secreta',
        'respuesta_secreta',
        'modo_oscuro',
        'activo',

    ];

    protected $hidden = [

        'password',
        'remember_token',

    ];

    protected function casts(): array
    {
        return [

            'email_verified_at' =>
                'datetime',

            'password' =>
                'hashed',

            'modo_oscuro' =>
                'boolean',

            'activo' =>
                'boolean',

        ];
    }

    public function rol()
    {
        return $this->belongsTo(
            Rol::class
        );
    }
}
