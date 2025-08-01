<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Producto; 
use App\Models\Pedido;

class DetallePedido extends Model
{
    protected $guarded = []; 

    public $timestamps = true; 

    public function producto(){
       return $this->belongsTo(Producto::class);
    }
    public function pedido(){
        return $this->belongsTo(Pedido::class);
    }
}
