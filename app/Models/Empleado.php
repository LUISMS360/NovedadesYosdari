<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
     protected $guarded = []; 

    public $timestamps = true; 

    public function pedidos(){
        return $this->hasMany(Pedido::class);
    }   
}
