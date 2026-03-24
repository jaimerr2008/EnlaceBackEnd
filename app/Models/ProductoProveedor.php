<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoProveedor extends Model
{
     use HasFactory;
   	public $timestamps  = true;
   	protected $table  = 'producto_proveedor';
	protected $hidden = ['created_at','updated_at'];
	 public function proveedores()
    {
        return $this->belongsTo('App\Models\Proveedor','proveedor_id');
    }

}
