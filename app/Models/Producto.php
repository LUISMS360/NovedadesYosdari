<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;
use App\Models\DetallePedido;

class Producto extends Model
{
    protected $guarded = [];

    public $timestamps = true; 

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function detallePedido(){
        return $this->hasMany(DetallePedido::class);
    }

}
