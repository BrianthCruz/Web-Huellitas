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
                <h1 class="m-0" >Editar producto</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li  class="breadcrumb-item">Productos</li>
                    <li " class="breadcrumb-item">Editar producto</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card" >
        <div class="card-header">
            <div class="card-body">
                <div class="row">

                    {!!Form::model($producto, ['route' => ['producto.update', $producto->id], 'method'=>'put', 'enctype'=>'multipart/form-data']) !!}

                    <div class="col-lg-12 col-sm-12 col-12">
                        <fieldset>
                            <legend>Datos de la categoria</legend>
                            <div class="row">
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTTextOnly('nombre', 'Nombre del producto', 'Nombre de la categoria a registrar', $producto->nombre, $errors, 40, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTTextOnly('descripcion', 'Descripción del producto', 'Descripción de la categoria a registrar', $producto->descripcion, $errors, 250, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTTextOnly('presentacion', 'Presentación del producto', 'Descripción de la categoria a registrar', $producto->presentacion, $errors, 250, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTList('categoria', 'Categoria', 'Categoria del producto', $categoria, $producto->categoria_id, $errors, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTList('marca', 'Marca', 'Marca del producto', $marca, $producto->marca_id,  $errors, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('preciopublico', 'Precio público', 'Precio otorgado al publico en general', $producto->precioPublico, $errors, true, false ) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('preciocompra', 'Precio compra', 'Precio al que se compro', $producto->precioCompra, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('preciomayoreo', 'Precio mayoreo', 'Precio al que se ofrece por mayoreo', $producto->precioMayorista, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('cantidadmayorista', 'Cantidad por mayoreo', 'Cantidad al que se ofrece por mayoreo', $producto->cantidadMayorista, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('cantidaddisponible', 'Cantidad disponible', 'Cantidad disponible', $producto->cantidadDisponible, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('cantidadminima', 'Cantidad mínima disponible', 'Cantidad minima disponible', $producto->cantidadMinima, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTNumeric('cantidadmaxima', 'Cantidad máxima disponible', 'Cantidad maxima disponible', $producto->cantidadMaxima, $errors, 10, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTText('codigodebarras', 'Código de barras', 'Codigo de barras del producto', $producto->codigoBarras, $errors, 250, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    {!! Form::UTFile('imagen', 'Imagen del producto', 'Imagen del producto a registrar', false, $errors, 250, true) !!}
                                </div>
                                <div class="col-lg-6 col-sm-6 col-6">
                                    <img src="{{URL::asset('imagenes/producto').'/'.$producto->imagen}}" style="width: 100px">
                                </div>

                            </div>

                            <div class="row" style="float: right;">
                                <a style="margin: 1rem;background-color: #FFC40A;" type="button" href="{{route('producto.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fa fa-arrow-left"></i></a>
                                <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Actualizar datos"><i class="fas fa-solid fa-check-circle"></i></button>
                            </div>
                        </fieldset>
                    </div>
                    {!!Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{asset('js/validatorFields.js')}}"></script>
@endsection
