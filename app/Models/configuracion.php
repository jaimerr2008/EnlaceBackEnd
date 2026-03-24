<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuracion extends Model
{
    use HasFactory;  
    public $timestamps  = true;
  
protected $table = 'configuraciones'; 
    protected $hidden = [
       'created_at', 'updated_at',
    ];
     public function empresa()
    {
        return $this->hasOne('App\Models\Empresa','id','empresa_id');
    }
}
