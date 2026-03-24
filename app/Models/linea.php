<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class linea extends Model
{
     use HasFactory;
	 public $timestamps  = true;
    protected $fillable = ['cod_lin','nom_lin','estado_lin','id'];
    protected $hidden = [
       'created_at', 'updated_at',
    ];
    public function sublineas()
    {
        return $this->hasMany('App\Models\sublinea');
    }
}
