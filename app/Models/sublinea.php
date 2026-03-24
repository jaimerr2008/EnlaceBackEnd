<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sublinea extends Model
{
    use HasFactory;
	 public $timestamps  = true;
  protected $hidden = [
       'created_at', 'updated_at',
    ];
    public function lineas()
    {
       return $this->belongsTo('App\Models\linea','linea_id');
    }
}
