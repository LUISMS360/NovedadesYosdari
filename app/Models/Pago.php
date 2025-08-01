<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pedido;

class Pago extends Model
{
    protected $guarded = []; 

    public $timestamps = true; 

    public function pedido(){
        return $this->hasOne(Pedido::class);
    }
}
