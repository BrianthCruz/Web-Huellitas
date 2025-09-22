@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        .masthead{
            padding-top: 15rem!important;
            padding-bottom: 15rem!important;
            background-image:linear-gradient(rgba(67, 80, 147, 0.65), rgba(0, 0, 0, .65)), url(../assets/img/bannerproductos.jpg)!important;
        }
    </style>
@endsection
@section('contenido')
    <header class="masthead">
        <div class="container">

            <div class="masthead-heading text-uppercase">Nuestros productos</div>

        </div>
    </header>
    <section class="page-section bg-light" id="portfolio">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase" style="color: #082271;">Productos de la empresa</h2>
                <h3 class="section-subheading text-muted">Te ofrecemos productos de alta calidad</h3>
            </div>
            <div class="row">
                @foreach($producto as $item)
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <!-- Portfolio item 1-->
                        <div class="portfolio-item">
                            <a class="portfolio-link" data-bs-toggle="modal" href="#portfolioModal{{$item->id}}">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content"><svg class="svg-inline--fa fa-plus fa-3x" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="plus" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M240 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H32c-17.7 0-32 14.3-32 32s14.3 32 32 32H176V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H240V80z"></path></svg><!-- <i class="fas fa-plus fa-3x"></i> Font Awesome fontawesome.com --></div>
                                </div>
                                <img style="width: 100%" class="img-fluid" src="{{asset('imagenes/producto/'.$item->imagen)}}" alt="...">
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading" style="color: #082271;">{{$item->nombre}}</div>
                                <div class="portfolio-caption-subheading text-muted">{{$item->descripcion}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="portfolio-modal modal fade" id="portfolioModal{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="close-modal" data-bs-dismiss="modal"><img src="{{asset('assets/img/close-icon.svg')}}" alt="Close modal" /></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="modal-body">
                                                <!-- Project details-->
                                                <img style="width: 100%" class="img-fluid" src="{{asset('imagenes/producto/'.$item->imagen)}}" alt="...">

                                                <h2 class="text-uppercase" style="color: #082271;">Juguetes para tus mascotas</h2>
                                                <p class="item-intro text-muted">Variedad de juguetes para asegurar la diversion de tu mascota</p>
                                                <ul>
                                                    <li style="text-align: start">Pelotas de diferentes tamaños y texturas.</li>
                                                    <li style="text-align: start">Juguetes masticables y resistentes, como los de caucho.</li>
                                                    <li style="text-align: start">Juguetes interactivos para dispensar golosinas.</li>
                                                    <li style="text-align: start">Peluches resistentes para perros.</li>
                                                    <li style="text-align: start">Juguetes con chirriador.</li>
                                                    <li style="text-align: start">Cuerdas para juegos de tira y afloja.</li>
                                                </ul>
                                                <p>Recuerda siempre seleccionar juguetes seguros, apropiados para el tamaño y tipo de mascota que tengas. También, es esencial supervisar el juego de tu mascota para evitar cualquier riesgo de ingestión accidental de partes del juguete o lesiones. ¡Diviértete jugando con tu peludo amigo!</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach

            </div>
        </div>
    </section>
    <!-- Portfolio item 1 modal popup-->
@endsection
