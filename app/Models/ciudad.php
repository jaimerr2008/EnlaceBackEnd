<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ciudad extends Model
{
      use HasFactory;
  public $timestamps  = true;
  protected $table = 'ciudades';

    protected $hidden = [
       'created_at', 'updated_at',
    ];
     public function departamento()
    {
        return $this->belongsTo('App\Models\departamento','departamento_id');
    }
     public function barrio()
    {
        return $this->hasMany('App\Models\Barrio');
    }
}