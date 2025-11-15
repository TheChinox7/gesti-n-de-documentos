<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyectos extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_encargado_id',
        'nombreproyecto',
        'areaproyecto_id',
        'requerimientoproyecto',
        'costototalproyecto',
        'fechainicioproyecto',
        'fechafinalproyecto',
        'certificadoproyecto',
        'certificadopoa',
        'cetificadobodega',
        'estudiodemercado',
        'tdrespecificaciones',
        'registrodecompras',
        'ordendecompra',
        'user_administrador_id',
        'registrodebodega',
        'informedepago',
        'estadodepago',
        'avanceproyecto',
        'estado',
        'estadoavance',
    ];
}
