<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Producto;

class Categoria extends Model
{
    protected $guarded = [];

    public $timestamps = true; 

    public function productos(){
        return $this->hasMany(Producto::class);
    }
}
