<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class departamento extends Model
{
      use HasFactory;
     public $timestamps  = true;

    protected $hidden = [
       'created_at', 'updated_at',
    ];
public function ciudad()
    {
        return $this->hasMany('App\Models\ciudad')->with('barrio.empresa');
    }
}
