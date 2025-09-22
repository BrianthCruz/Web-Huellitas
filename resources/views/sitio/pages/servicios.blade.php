@extends('sitio.layout.principal')
<style>
    .masthead{
        padding-top: 15rem!important;
        padding-bottom: 15rem!important;
        background-image: linear-gradient(rgba(67, 80, 147, 0.65), rgba(0, 0, 0, .65)), url(../assets/img/bannerservicios.jpg)!important;
    }
</style>
@section('contenido')
    <header class="masthead">
        <div class="container">

            <div class="masthead-heading text-uppercase">Nuestros servicios</div>

        </div>
    </header>

    <div class="row" style="margin-top: 1rem">
        <div class="container" style="margin-top: 3rem">
            <div class="text-center">
                <h2 class="section-heading text-uppercase" style="color: #082271;">Cónoce nuestros servicios</h2>
                <h3 class="section-subheading text-muted">Tenemos todo tipo de servicios para tu mascota</h3>
            </div>
        </div>
        <div class="card col-12 col-lg-4" style="border:none" >
            <div style="margin:2rem; background-color: #082271; box-shadow: 10px 5px 5px #aeb6ec; border-radius: 1rem">
                <img src="{{asset('assets/img/about/consulta12.jpg')}}" style="border-radius: 1rem 1rem 0rem 0rem;"
                     class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title" style="color:#FFFFFF">Consultas médicas</h5>
                    <p class="card-text" style="color:#FFFFFF;">Ofrecemos consultas y tratamientos para tus mascotas</p>
                </div>
                <ul class="list-group list-group-flush" style="border-radius: 0 0 1rem 1rem!important;">
                    <li class="list-group-item" >Salud</li>
                    <li class="list-group-item" >$500 por consulta</li>
                </ul>
            </div>
        </div>
        <div class="card col-12 col-lg-4" style="border: none" >
            <div style="margin:2rem;background-color: #082271; box-shadow: 10px 5px 5px #aeb6ec; border-radius:1rem">
                <img src="{{asset('assets/img/about/corte.jpg')}}" style="border-radius: 1rem 1rem 0rem 0rem;
                   " class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title" style="color:#FFFFFF">Estética canina</h5>
                    <p class="card-text" style="color:#FFFFFF;">Ofrecemos cortes y baños para tu mascota</p>
                </div>
                <ul class="list-group list-group-flush" style="border-radius: 0 0 1rem 1rem!important;">
                    <li class="list-group-item" >Estética</li>
                    <li class="list-group-item" >$300 el corte</li>
                    <li class="list-group-item" >$150 el baño</li>
                </ul>
            </div>
        </div>
        <div class="card col-12 col-lg-4" style="border: none" >
            <div style="margin:2rem;background-color: #082271; box-shadow: 10px 5px 5px #aeb6ec; border-radius: 1rem">
                <img src="{{asset('assets/img/about/cirugia.jpg')}}" style="border-radius: 1rem 1rem 0rem 0rem;"class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title" style="color:#FFFFFF">Cirujía</h5>
                    <p class="card-text" style="color:#FFFFFF;">Si tu mascota requiere intervención por medio de cirujía te podemos ayudar</p>
                </div>
                <ul class="list-group list-group-flush" style="border-radius: 0 0 1rem 1rem!important;" >
                    <li class="list-group-item" >Salud</li>
                    <li class="list-group-item" >$4000</li>
                </ul>
            </div>
        </div>
    </div>


@endsection
