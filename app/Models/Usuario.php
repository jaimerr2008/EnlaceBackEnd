<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
 
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 

class Usuario extends Authenticatable
{
       use HasFactory;
       use Notifiable;
    public $timestamps  = true;
    protected $fillable = [
    	'usu_nombre','usu_login','usu_ultimo_cc','usu_estado','perfiles_id'
    ];

    protected $hidden = [
        'usu_clave', 'remember_token', 'created_at', 'updated_at',
    ];
       public function perfiles()
    {
      return $this->belongsTo('App\Models\Perfil');

    }
     public function barrio()
    {
        return $this->belongsTo('App\Models\Barrio');
    }
     public function empresa()
    {
      return $this->belongsTo('App\Models\Empresa','empresa_id');

    }
}
