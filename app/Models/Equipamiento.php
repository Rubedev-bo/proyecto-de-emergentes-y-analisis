<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipamiento extends Model
{
    protected $table = 'equipamiento';
    protected $primaryKey = 'equipamiento_id';
    public $timestamps = false;

    protected $fillable = [
        'equipamiento_id',
        'tipo_actividad',
        'categoria',
        'item',
        'explicacion'
    ];

}