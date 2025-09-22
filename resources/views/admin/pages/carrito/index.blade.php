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
                    <li class="breadcrumb-item active">Principal</li>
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
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-7 col-sm-7 col-7">
                                <h6>{{$data->total()}} productos encontrados.
                                    Página {{($data->total() == 0) ? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} productos por página.
                                    {{($data->total() == 0) ? '0' : $data->perPage()}}</h6>
                            </div>
                            <div class="col-lg-5 col-sm-5 col-5">
                                <form action="{{route('carrito.index')}}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" value="{{$search}}"
                                               placeholder="Dato a buscar">
                                        <span class="input-group-text">
                                            <button class="btn btn-primary" type="submit">Buscar</button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($data as $row)
                                <div class="col-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <h2>{{$row->nombre}}</h2>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <img src="{{URL::asset('imagenes/producto').'/'.$row->imagen}}"
                                                     style="width: 100px">
                                            </div>
                                            <div class="row">
                                                <label>{{$row->descripcion}}</label><br>
                                                <h3>Precio: ${{$row->precioPublico}}</h3><br>
                                                <h3>Cantidad disponible: {{$row->cantidadDisponible}}</h3>
                                            </div>
                                        </div>
                                        <div class="card-footer" style="text-align: center">
                                            <a type="button" class="btn-success" href="{{route('carrito.show', $row->id)}}" style="padding: 10px">Ver detalles</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                      {{ $data->setPath(route('carrito.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
