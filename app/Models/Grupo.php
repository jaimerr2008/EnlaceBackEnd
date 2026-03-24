<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    //
      use HasFactory;
    protected $table    = 'grupos';
    protected $fillable = [
        'id',
        'nombre',
        'icono',
        'estado',
    ];
    protected $hidden = ['created_at', 'updated_at'];

    public function modulos()
    {
        return $this->hasMany('App\Models\Modulo');
    }

}
