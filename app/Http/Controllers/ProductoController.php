<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
class ProductoController
{
    /**
     * Display a listing of the resource.
     */
   public function index($categoria = null)
    {
        if ($categoria) {
            $productos = Producto::with('categoria')
                ->whereHas('categoria', function ($query) use ($categoria) {
                    $query->where('nombre', $categoria);
                })
                ->get();
        } else {
            $productos = collect(); // colección vacía
        }

        return view('pages.categorias', compact('productos'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $producto = Producto::find($id);
        if(!$producto){
            return redirect()->route('productos.index');
        }
        return redirect()->route('productos.index')->with('data',$producto);
    }

    public function buscar(Request $request)
    {
        $query = $request->input('q');

        $productos = Producto::with('categoria')
            ->where('nombre', 'LIKE', "%{$query}%")
            ->orWhere('marca', 'LIKE', "%{$query}%")
            ->orWhere('unitario', 'LIKE', "%{$query}%")
            ->orWhereHas('categoria', function ($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%");
            })
            ->get();

        return view('pages.resultados_busqueda', compact('productos', 'query'));
    }
   
}
