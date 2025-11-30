<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';
    protected $primaryKey = 'reserva_id';
    

    const UPDATED_AT = 'fecha_confirmacion';
    const CREATED_AT = 'fecha_reserva';

    protected $fillable =[
        'reserva_id',
        'experiencia_id',
        'numero_reserva',
        'fecha_experiencia',
        'fecha_reserva',
        'numero_adultos',
        'numero_ninos',
        'nombre_completo',
        'email',
        'telefono',
        'estado',
        'precio_total',
        'confirmacion_automatica',
        'fecha_confirmacion',
        'admin_id'
    ];

    public function experiencia()
    {
        return $this->belongsTo(Experiencia::class, 'experiencia_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

}
