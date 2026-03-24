<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Perfil extends Model
{
    //
 use HasFactory;
    use Notifiable;
    protected $table    = 'perfiles';
    protected $fillable = [
        'id',
         'per_monbre',
         'per_estado'
    ];
    protected $hidden = ['created_at', 'updated_at'];

    public function users()
    {
        return $this->belongsTo('App\Models\Usuario')->withTimestamps();
    }
    public function modulos()
    {
        return $this->belongsToMany('App\Models\Modulo');
    }

}
