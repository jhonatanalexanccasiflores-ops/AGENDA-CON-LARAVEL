<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direccion extends Model
{
    protected $table = 'direcciones';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'correo',
        'direccion'
    ];

    // 🔥 IMPORTANTE porque tu tabla no tiene timestamps
    public $timestamps = false;
}