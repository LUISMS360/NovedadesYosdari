@extends('layoutApp.app')
@section('title','Novedades Yosdari-Inicio')
@section('content')
@include('components_app.carrusel')
@component('components_app.box-divisor')
    @slot('content','Productos Destacados')
@endcomponent
<div class="container">
  <div class="row">
   <div class="col-12 col-sm-6 col-md-4 mb-4">
        @component('components_app.card',[
            'image'=>asset('asstes/img/audifonosNegros.png'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Audifonos Negros
            @endslot
            @slot('content')
                Audifonos Negros Sonny de alta calidad con 
                conctividad Bluethu 5.0 + 20 horas de duracion
                de hora
            @endslot
        @endcomponent
    </div>
   <div class="col-12 col-sm-6 col-md-4 mb-4">
        @component('components_app.card',[
            'image'=>asset('asstes/img/cargador.png'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Cargador Generico Tipo C
            @endslot
            @slot('content')
                Cargador Carga rapida compatibilidad con entrada
                tipo C para cualquier dispositivo
            @endslot
        @endcomponent
    </div>
    <div class="col-12 col-sm-6 col-md-4 mb-4">
       @component('components_app.card',[
            'image'=>asset('asstes/img/lampara_ventilador.jpg'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Lampara Con Ventildor
            @endslot
            @slot('content')
                Lampara con ventilador para el uso de tareas del 
                dia a dia + cargador incorporado
            @endslot
        @endcomponent
    </div>
  </div>
</div> 
<div class="container">
  <div class="row">
    <div class="col-12 col-sm-6 col-md-4 mb-4">
        @component('components_app.card',[
            'image'=>asset('asstes/img/protector.png'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Protector para Celular
            @endslot
            @slot('content')
                Protector generico para celular de alta resistencia
                cuenta con una mica ultraresistente
            @endslot
        @endcomponent
    </div>
    <div class="col-12 col-sm-6 col-md-4 mb-4">
        @component('components_app.card',[
            'image'=>asset('asstes/img/pinturaSpray.png'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Pintura Spray
            @endslot
            @slot('content')
                Pintura de alta calidad para cualquier base de trabajo 
                con un secado rapido y un acabado fino
            @endslot
        @endcomponent
    </div>
   <div class="col-12 col-sm-6 col-md-4 mb-4">
       @component('components_app.card',[
            'image'=>asset('asstes/img/tapers.png'),
            'url'=> '#',
            'buttonText'=> 'Ver mas'
            ])
            @slot('title')
                Tapers
            @endslot
            @slot('content')
                Los mejores tapers para poder llevar su comida de la 
                mejor manera y mantenerla siempre calienta a donde 
                sea que vaya
            @endslot
        @endcomponent
    </div>
  </div>
</div>
@component('components_app.box-divisor')
    @slot('content','No te lo puedes Perder')
@endcomponent 
<div class="contendor-img-publicidad">
    @component('components_app.box-imagen-publicidad',
    [   
        'image'=>asset('asstes/img/descuento1.png'),       
        'image1'=>asset('asstes/img/audifonos.jpg')        
    ])

    @endcomponent

    @component('components_app.box-imagen-publicidad',
    [   
        'image'=>asset('asstes/img/descuento1.png'),        
        'image1'=>asset('asstes/img/audifonos.jpg')        
    ])

    @endcomponent
</div>
@component('components_app.box-divisor')
    @slot('content','Ultimos Publicados')
@endcomponent
<div class="container">
  <div class="row">
    <div class="col-12 col-sm-6 col-lg-3 mb-4">
      @component('components_app.card',[
          'image'=>asset('asstes/img/tomatodos.png'),
          'url'=> '#',
          'buttonText'=> 'Ver más'
        ])
        @slot('title')
          Tomatodos
        @endslot
        @slot('content')
          Los mejores tomatodos de la mejor calidad para que 
          puede llevar su bebida preferida a cualquier lugar
        @endslot
      @endcomponent
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3 mb-4">
      @component('components_app.card',[
          'image'=>asset('asstes/img/usb.png'),
          'url'=> '#',
          'buttonText'=> 'Ver más'
        ])
        @slot('title')
          USB
        @endslot
        @slot('content')
          USB con una transferencia de datos rapida para cualquier 
          tipo de archivo que desea transportar
        @endslot
      @endcomponent
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3 mb-4">
      @component('components_app.card',[
          'image'=>asset('asstes/img/chompa.png'),
          'url'=> '#',
          'buttonText'=> 'Ver más'
        ])
        @slot('title')
          Chompa
        @endslot
        @slot('content')
         Chompa de lana ideal para climas helados con un 
         diseño elegante y perfecto para la temporada de 
         invierno
        @endslot
      @endcomponent
    </div>
    
    <div class="col-12 col-sm-6 col-lg-3 mb-4">
      @component('components_app.card',[
          'image'=>asset('asstes/img/bufandas.png'),
          'url'=> '#',
          'buttonText'=> 'Ver más'
        ])
        @slot('title')
          Bufanda
        @endslot
        @slot('content')
          La bufandas para climas frios para hombre y mujeres
          ideal para la temporada de invierno y viajes largos
        @endslot
      @endcomponent
    </div>
  </div>
</div>
@endsection