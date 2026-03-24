<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class listas_precio extends Model
{
      use HasFactory;
  	public $timestamps  = true;
	protected $hidden = ['created_at','updated_at'];
	 public function presentacion()
    {
        return $this->belongsTo('App\Models\presentacion','presentacion_id');

    }
}
