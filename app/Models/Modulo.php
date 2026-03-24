<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    //
     use HasFactory;
    protected $table    = 'modulos';
    protected $fillable = [
        'id',
        'nombre_modulo',
        'ruta',
        'grupo_id',
        'icono',
        'estado',
    ];
    protected $hidden = ['created_at', 'updated_at'];

    public function perfiles()
    {
        return $this->belongsToMany('App\Models\Perfil');

    }

    public function grupos()
    {
        return $this->belongsTo('App\Models\Grupo','grupo_id');
    }

}
