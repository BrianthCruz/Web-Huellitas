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
                <h1 class="m-0" >Mostrar producto</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li  class="breadcrumb-item">Productos</li>
                    <li  class="breadcrumb-item">Mostrar producto</li>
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

                    <div class="col-lg-12 col-sm-12 col-12">
                        <fieldset>
                            <legend>Datos del producto</legend>
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 col-6">
                                    <img src="{{URL::asset('imagenes/producto').'/'.$data->imagen}}"
                                         style="width: 300px">
                                </div>
                                <div class="col-lg-4 col-sm-6 col-6">
                                    <label>Nombre: <span style="font-weight: 600;">{{$data->nombre}}</span></label><br>
                                    <label>Descripcion: <span style="font-weight: 600;">{{$data->descripcion}}</span></label><br>
                                    <label>Categoria: <span style="font-weight: 600;">{{$data->categoria->nombre}}</span></label><br>
                                    <label>Marca: <span style="font-weight: 600;">{{$data->marca->nombre}}</span></label><br>
                                    <label>Presentacion: <span style="font-weight: 600;">{{$data->presentacion}}</span></label><br>
                                    <label>Precio publico: <span style="font-weight: 600;">{{$data->precioPublico}}</span></label><br>
                                </div>
                                <div class="col-lg-4 col-sm-6 col-6">
                                    <label>Precio compra: <span style="font-weight: 600;">{{$data->precioCompra}}</span></label><br>
                                    <label>Precio mayorista: <span style="font-weight: 600;">{{$data->precioMayorista}}</span></label><br>
                                    <label>Cantidad disponible: <span style="font-weight: 600;">{{$data->cantidadDisponible}}</span></label><br>
                                    <label>Cantidad minima: <span style="font-weight: 600;">{{$data->cantidadMinima}}</span></label><br>
                                    <label>Cantidad maxima: <span style="font-weight: 600;">{{$data->cantidadMaxima}}</span></label><br>
                                    <label>Codigo de barras <span style="font-weight: 600;">{{$data->codigoBarras}}</span></label>
                                </div>
                            </div>

                            <div class="row" style="float: right;">
                                <a style="margin: 1rem;background-color: #FFC40A;" type="button" href="{{route('producto.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fa fa-arrow-left"></i></a>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
