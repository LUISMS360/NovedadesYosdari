<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Producto;

class CarritoController extends Controller
{
    public function index(){
        return view('pages.carrito');
    } 
    public function agregar(Request $request)
    {
        $productoId = $request->input('producto_id');
        $cantidad = (int) $request->input('cantidad', 1); // Default: 1

        // Obtener el producto desde la base de datos
        $producto = Producto::find($productoId);

        if (!$producto) {
            return redirect()->back()->with('error', 'Producto no encontrado.');
        }

        // Obtener el carrito de la sesión o crear uno vacío
        $carrito = session()->get('carrito', []);

        // Si el producto ya está en el carrito, sumamos la cantidad
        if (isset($carrito[$productoId])) {
            $carrito[$productoId]['cantidad'] += $cantidad;
            // Límite de 10 por producto
            if ($carrito[$productoId]['cantidad'] > 10) {
                $carrito[$productoId]['cantidad'] = 10;
            }
        } else {
            // Agregar nuevo producto al carrito
            $carrito[$productoId] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'imagen' => $producto->imagen,
                'cantidad' => $cantidad,
            ];
        }

        // Guardar en la sesión
        session()->put('carrito', $carrito);

        $carritoCount = array_sum(array_column($carrito, 'cantidad'));
        session()->put('carrito_count', $carritoCount);

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }
    public function obtenerCarrito()
    {
        // Obtener el carrito de la sesión
        $carrito = session()->get('carrito', []);

        // Calcular totales
        $total_productos = collect($carrito)->sum('cantidad');
        $total_precio = collect($carrito)->reduce(function ($total, $item) {
            return $total + ($item['precio'] * $item['cantidad']);
        }, 0);

        session()->put('carrito_count', $total_productos);
        
        return view('pages.carrito', compact('carrito', 'total_productos', 'total_precio'));
    }

}
