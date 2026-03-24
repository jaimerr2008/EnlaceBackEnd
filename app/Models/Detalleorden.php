<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detalleorden extends Model
{
      use HasFactory;
  protected $table = 'detalle_ordenes';
  public $timestamps  = true;
  protected $hidden = ['created_at','updated_at'];
   public function producto()
    {
        return $this->belongsTo('App\Models\Producto','producto_id');
    }
    public function cliente()
    {
        return $this->Hasone('App\Models\Usuario','id','cliente_id')->with('barrio');
    }
    public function productos()
    {
        return $this->Hasone('App\Models\Producto','id','producto_id')->with('productoe');
    }
}
