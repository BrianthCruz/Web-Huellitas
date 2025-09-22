@extends('admin.layout.principal')
@section('encabezado')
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
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Producto</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Producto</a></li>
                    <li class="breadcrumb-item active">Nuevo producto</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card">
        <div class="card-header">
        </div>
        <div class="card-body">
            <div class="row">

                {!!Form::open(['route' => 'producto.store', 'method' => 'post', 'enctype'=>'multipart/form-data']) !!}

                <div class="col-lg-12 col-sm-12 col-12">
                    <fieldset>
                        <legend>Datos del producto</legend>
                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-6">
                                {!! Form::UTTextOnly('nombre', 'Nombre del producto', 'Nombre de la categoria a registrar', null, $errors, 40, true) !!}
                            </div>

                            <div class="col-lg-6 col-sm-6 col-6">
                                {!! Form::UTTextOnly('presentacion', 'Presentación del producto', 'Descripción de la categoria a registrar', null, $errors, 250, true) !!}
                            </div>

                            <div class="col-lg-12 col-sm-12 col-12">
                                {!! Form::UTFile('imagen', 'Imagen del producto', 'Imagen del producto a registrar', null, $errors, 250, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-4">
                                {!! Form::UTTextOnly('descripcion', 'Descripción del producto', 'Descripción de la categoria a registrar', null, $errors, 250, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-4">
                                {!! Form::UTTextOnly('descripcion', 'Descripción del producto', 'Descripción de la categoria a registrar', null, $errors, 250, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-4">
                                {!! Form::UTList('categoria', 'Categoria', 'Categoria del producto', $categoria, null, $errors, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-4">
                                {!! Form::UTList('marca', 'Marca', 'Marca del producto', $marca, null, $errors, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('preciopublico', 'Precio público', 'Precio otorgado al publico en general', null, $errors, true, false ) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('preciocompra', 'Precio compra', 'Precio al que se compro', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('preciomayoreo', 'Precio mayoreo', 'Precio al que se ofrece por mayoreo', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('cantidadmayorista', 'Cantidad por mayoreo', 'Cantidad al que se ofrece por mayoreo', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('cantidaddisponible', 'Cantidad disponible', 'Cantidad disponible', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('cantidadminima', 'Cantidad mínima disponible', 'Cantidad minima disponible', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-2 col-sm-2 col-2">
                                {!! Form::UTNumeric('cantidadmaxima', 'Cantidad máxima disponible', 'Cantidad maxima disponible', null, $errors, 10, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-4">
                                {!! Form::UTText('codigodebarras', 'Código de barras', 'Codigo de barras del producto', null, $errors, 250, true) !!}
                            </div>

                        </div>

                        <div class="row" style="float: right;">
                            <a style="margin: 1rem;" type="button" href="{{route('producto.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fas fa-solid fa-backward"></i></a>
                            <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Registrar categoria"><i class="fas fa-solid fa-check-circle"></i></button>
                        </div>
                    </fieldset>
                </div>
                {!!Form::close() !!}
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{asset('js/validatorFields.js')}}"></script>
@endsection
