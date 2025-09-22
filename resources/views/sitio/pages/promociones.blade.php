@extends('sitio.layout.principal')
<style>
    .masthead{
        padding-top: 15rem!important;
        padding-bottom: 15rem!important;
        background-image:linear-gradient(rgba(67, 80, 147, 0.65), rgba(0, 0, 0, .65)), url(../assets/img/bannercontacto.jpg)!important;
    }
</style>
@section('contenido')
    <header class="masthead">
        <div class="container">

            <div class="masthead-heading text-uppercase">Promociones</div>

        </div>
    </header>
    <div class="container" style="margin-top: 3rem">
        <div class="card text-center col-lg-12 col-12">
            <div class="card-header" style="background-color: #082271;">
                <h2 style="color: #FFFFFF">Ofertas especiales</h2>
            </div>
            <div class="card-body"> <h1> 50% de descuento en tu primer servicio</h1></h5>
                <p class="card-text" style="padding-left: 5rem; padding-right: 5rem">¡No dejes pasar esta oportunidad única de brindarle a tu mascota el cuidado que se merece a la mitad del costo! La oferta es válida por tiempo limitado, así que no dudes en contactarnos y reservar una cita para tu amado compañero.</p>
            </div>
            <div class="card-footer text-body-secondary">
                Oferta disponible por tiempo limitado
            </div>
        </div>
        <div class="card text-center col-lg-12 col-12" style="margin-top: 3rem">
            <div class="card-body"> <h1>3x2 en juguetes para tu mascota</h1></h5>
                <p class="card-text" style="padding-left: 5rem; padding-right: 5rem">En huellitas, queremos que tu amado peludo se divierta y disfrute al máximo, ¡por eso hemos preparado una oferta especial de 3x2 en juguetes para tu mascota! Ahora puedes consentir a tu fiel compañero con tres increíbles juguetes por el precio de dos.</p>
            </div>
            <div class="card-footer text-body-secondary">
                Oferta disponible por tiempo limitado
            </div>
        </div>
    </div>


@endsection
