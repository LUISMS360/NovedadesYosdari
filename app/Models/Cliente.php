<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Pedido;

class Cliente extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
    'nombres',
    'apellidos', 
    'gmail',
    'direccion', 
    'telefono', 
    'password'
    ] ;

    public $timestamps = true;

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
