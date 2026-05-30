<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contacto extends Model
{
    use SoftDeletes;

    protected $table = 'contactos';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'correo',
        'direccion',
        'fecha_nacimiento',
        'foto',
        'categoria_id',
        'user_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(
            Categoria::class
        );
    }
}