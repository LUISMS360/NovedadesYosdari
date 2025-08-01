<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\DetallePedido;
use App\Models\Pago;


class Pedido extends Model
{
     protected $guarded = []; 

    public $timestamps = true; 

    public function cliente(){
        return $this->belongsTo(Cliente::class);
    }
    public function empleado(){
        return $this->belongsTo(Empleado::class);
    }
    public function detallePedidos(){
        return $this->hasMany(DetallePedido::class);
    }
    public function pago(){
        return $this->belongsTo(Pago::class);
    }
}
