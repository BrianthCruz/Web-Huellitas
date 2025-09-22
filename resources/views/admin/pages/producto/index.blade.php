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
            <ul>
                <a type="button" href="{{route('producto.create')}}" class="btn btn-primary"
                   title="Crear un nueva categoria">
                    <i class="fas fa-solid fa-plus">
                        Nuevo producto</i></a>
            </ul>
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
                                <form action="{{route('producto.index')}}" method="get">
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
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Presentacion</th>
                                <th>Cantidad disponible</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td><img src="{{URL::asset('imagenes/producto').'/'.$row->imagen}}"
                                             style="width: 100px">
                                    </td>
                                    <td>{{$row->nombre}}</td>
                                    <td>{{$row->presentacion}}</td>
                                    <td>{{$row->cantidadDisponible}}</td>
                                    <td>
                                        <a class="btn btn-success" href="{{route('producto.show',$row->id)}}"
                                           title="Mostrar categoria"><i class="fas fa-solid fa-eye"></i></a>
                                        <a class="btn btn-warning" href="{{route('producto.edit',$row->id)}}"
                                           title="Mostrar categoria a editar"><i class="fas fa-solid fa-pen"></i></a>
                                        <a class="btn btn-danger" href="{{route('producto.delete',$row->id)}}"
                                           title="Eliminar categoria"><i class="fas fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('producto.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
