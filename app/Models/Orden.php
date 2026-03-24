<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
     use HasFactory;
  protected $table = 'ordenes';
  public $timestamps  = true;
  protected $hidden = ['created_at','updated_at'];
    public function clientes()
    {
        return $this->belongsTo('App\Models\Usuario','cliente_id')->with('barrio');
    
    }
 

 
 public function detalle_ordenes()
    {
        return $this->belongsToMany('App\Models\Producto','detalle_ordenes')->withPivot('det_ord_fecha','producto_id','det_ord_cantidad','det_ord_vunitario','det_ord_vtotal','det_ord_estado','det_ord_descuento','cliente_id','orden_numero');
    }
     public function empresa()
    {
        return $this->hasOne('App\Models\Empresa','id','empresa_id');
    }
     public function detalle_ordenes2()
    {
        return $this->hasMany('App\Models\Detalleorden','orden_id')->with('productos');
    }
    public function configuracion()
    {
        return $this->hasOne('App\Models\configuracion','empresa_id','empresa_id');
    }
}
