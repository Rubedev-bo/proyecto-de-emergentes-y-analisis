<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AuditoriaReserva extends Model
{
    protected $table = 'auditoriareserva';
    protected $primaryKey = 'auditoria_id';

    const UPDATED_AT = 'fecha_actualizacion' ;
    
    const CREATED_AT = 'fecha_cambio';

    protected $fillable =[
        'auditoria_id',
        'reserva_id',
        'admin_id',
        'estado_anterior',
        'estado_nuevo',
        'fecha_cambio',
        'observaciones',
        'fecha_actualizacion'
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class,  'reserva_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}