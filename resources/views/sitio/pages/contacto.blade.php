@extends('sitio.layout.principal')
@section('custom_css')
    <style>
        .masthead{
            padding-top: 15rem!important;
            padding-bottom: 15rem!important;
            background-image: linear-gradient(rgba(67, 80, 147, 0.65), rgba(0, 0, 0, .65)), url(../assets/img/bannerpromocion.jpg)!important;
        }
    </style>
@endsection

@section('contenido')

    <header class="masthead">
        <div class="container">

            <div class="masthead-heading text-uppercase">Contacto</div>

        </div>
    </header>
    <div class="container" >

        {!! Form::open(['route'=> 'sendmessages', 'method' => 'post']) !!}
            <div class="container" style="margin-top: 3rem">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase" style="color: #082271;">Huellitas quiere escucharte</h2>
                    <h3 class="section-subheading text-muted">Contáctanos mediante este formulario</h3>
                </div>
                @if(Session::has('status'))
                    <div class="col-md-12 alert-section">
                        <div class="alert alert-{{Session::get('status_type')}}" style="text-align: center; padding: 5px; margin-bottom: 5px;">
            <span style="font-size: 20px; font-weight: bold;">
            {{Session::get('status')}}
            @php
                Session::forget('status');
            @endphp
            </span>
            </div>
            </div>
            @endif
                <div class="row">

                </div>
                <div class="col-12 col-lg-4" style="padding-bottom: 1rem">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ingresa nombre completo" title="El valor que quieras ingresar" maxlength="75" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                </div>
                <div class="col-12 col-lg-4"style="padding-bottom: 1rem">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@gmail.com" title="ingresa un correo electronico valido"maxlength="50">
                </div>
                <div class="col-12 col-lg-4"style="padding-bottom: 1rem">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" placeholder="10 dígitos" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                </div>
                <div class="col-12"style="padding-bottom: 1rem">
                    <label for="inputAddress2" class="form-label">Mensaje</label>
                    <textarea type="text" class="form-control" name="mensaje" id="inputAddress2" placeholder="Redacta un mensaje" rows="5"></textarea>
                </div>
                <div class="col-12"style="padding-bottom: 1rem">
                    <button type="submit" class="btn btn-primary">Mandar mensaje</button>
                </div>
            </div>
        {!! Form::close() !!}
    </div>

@endsection

