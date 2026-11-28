<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresa';

    protected $fillable = [
        'rut',
        'nombre_empresa',
        'razon_social',
        'email',
        'telefono',
        'nombre_encargado',
        'nombre_banco',
        'numero_cuenta',
        'tipo_cuenta',
        'estado',
    ];
}
