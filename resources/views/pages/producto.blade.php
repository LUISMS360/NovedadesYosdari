@extends('layoutApp.app')
@section('title','Novedades Yosdari-Producto')
@section('content')
<x-producto-unit>
    <div class="card" style="max-height: 200px;">
        <img class="img-fluid" src="{{ $producto->imagen }}" alt="Title" style="max-width: 200px;"/>
        <div class="card-body">
            <h4 class="card-title">{{$producto->nombre}}</h4>
            <p class="card-text">{{$producto->marca}}</p>
            <p class="card-text">{{$producto->categoria->nombre}}</p>
            <p class="card-text">{{$producto->precio}}</p>
            <p class="card-text">{{$producto->categoria->descripcion}}</p>
        </div>
    </div>    
</x-producto-unit>
@endsection