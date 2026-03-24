<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class baja_usuario extends Model
{
   use HasFactory;
   public    $timestamps      = true;
   protected $hidden          = ['created_at','updated_at'];
}
