<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
   use HasFactory;
  public $timestamps  = true;
   protected $table  = 'proveedores';
  protected $hidden = [
       'created_at', 'updated_at',
    ];
     
}
