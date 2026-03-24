<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
     use HasFactory;
  	public $timestamps  = true;
	protected $hidden = ['created_at','updated_at'];
	public function proveedores()
    {
        return $this->belongsToMany('App\Models\Proveedor');

    }
    public function listas_precio()
    {
        return $this->hasMany('App\Models\listas_precio','productos_id')->with('presentacion');

    }
public function sublineas()
    {
        return $this->hasone('App\Models\sublinea','id','sub_linea_id')->with('lineas');

    }
    public function productoe() {
        return $this->hasone('App\Models\Productoe', 'producto_id');
    }

}
