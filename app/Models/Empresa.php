<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
	{
          use HasFactory;
		public    $timestamps 	    = true;
 		protected $hidden 	    	= ['created_at','updated_at'];
  
    public function barrio()
    {
        return $this->belongsTo('App\Models\Barrio','barrio_id')->with('ciudad');
    }
    
    public function lineas()
    {
        return $this->hasMany('App\Models\linea')->with('sublineas');
    }
    public function cobertura()
    {
        return $this->hasMany('App\Models\cobertura')->with('barrio');
    }
    
}
