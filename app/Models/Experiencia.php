<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Experiencia extends Model
{
    protected $table = 'experiencia';
    protected $primaryKey = 'experiencia_id';

    const UPDATED_AT = null;

    const CREATED_AT = 'fecha_creacion';

    protected $fillable =[
        'experiencia_id',
        'comunidad_id',
        'nombre',
        'imagen_principal',
        'descripcion_corta',
        'descripcion_completa',
        'duracion_estimada',
        'precio_bs',
        'tipo_actividad',
        'estado',
        'fecha_creacion',
    ];

    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class, 'comunidad_id');
    }
}