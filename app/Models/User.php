<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Notifiable;

    protected $table = 'administrador';
    protected $primaryKey = 'admin_id';

    const UPDATE_AT = null ;
    
    const CREATE_AT = 'fecha_creacion';

    protected $fillable = [
        'usuario',
        'contrasena_hsh',
        'rol',
        'comunidad_id',
        'fecha_creacion'
    ];

    
    protected $hidden = [
        'contraseña_hsh'
    ];

    
    public function getAuthPassword()
    {
        return $this->contrasena_hsh;
    }
}
