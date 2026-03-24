<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productoe extends Model
{
     use HasFactory;
    protected $table = 'producto_e';
  	public $timestamps  = true;
	protected $hidden = ['created_at','updated_at'];
	 
    
    public function sublineas()
    {
        return $this->hasone('App\Models\sublinea','id','sub_linea_id')->with('lineas');
    }
    
    public function producto() {
	    return $this->hasone('App\Models\Producto', 'id', 'producto_id');
	}
}
