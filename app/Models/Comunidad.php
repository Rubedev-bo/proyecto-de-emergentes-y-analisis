<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comunidad extends Model
{
    protected $table = 'comunidad';
    protected $primaryKey = 'comunidad_id';
    

    const UPDATED_AT = null ;
    
    const CREATED_AT = 'fecha_creacion';

    protected $fillable =[
        'nombre',
        'imagen_representativa',
        'descripcion',
        'contacto_telefono',
        'contacto_email',
        'punto_partida_sorata',
        'dificultad_acceso',
        'recomendaciones_acceso',
        'fecha_creacion'
    ];

}
