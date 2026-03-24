<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

 

class Barrio extends Model
{
      use HasFactory;
 public $timestamps  = true;

    protected $hidden = [
       'created_at', 'updated_at',
    ];

       public function ciudad()
    {
        return $this->belongsTo('App\Models\ciudad','ciudad_id')->with('departamento');
    }   
    public function empresa()
    {
        return $this->hasMany('App\Models\Empresa','barrio_id');
    }
}
