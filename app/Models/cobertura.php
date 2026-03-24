<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cobertura extends Model
{
      use HasFactory;
    public $timestamps  = true;
  

    protected $hidden = [
       'created_at', 'updated_at',
    ];
     public function empresa()
    {
        return $this->belongsTo('App\Models\Empresa','empresa_id');
    }
     public function barrio()
    {
        return $this->belongsTo('App\Models\Barrio','barrio_id')->with('ciudad');
    }
}
