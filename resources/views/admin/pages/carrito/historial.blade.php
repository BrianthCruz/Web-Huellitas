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
                <h1 class="m-0">Historial de compra</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Historial</a></li>
                    <li class="breadcrumb-item active">Principal</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card">
        <div class="card-header">
            {{--            <ul style="text-align: end; margin:0;">--}}
            {{--                <a type="button"  href="" class="btn btn-primary"--}}
            {{--                   title="Crear un nueva categoria">--}}
            {{--                    <i class="fas fa-solid fa-plus">--}}
            {{--                        Comprar</i></a>--}}
            {{--            </ul>--}}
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

                        </div>
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Cantidad Solicitada</th>
                                <th>Precio</th>
                                <th>Total a pagar</th>
                                <th>Estatus</th>
                                <th>Fecha de actualización</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr data-total="{{$row->precioUnitario*$row->cantidad}}" data-cantidad="{{$row->cantidad}}">
                                    <td><img src="{{URL::asset('imagenes/producto').'/'.$row->producto->imagen}}"
                                             style="width: 100px">
                                    </td>
                                    <td>{{$row->producto->nombre}}</td>
                                    <td>{{$row->cantidad}}</td>
                                    <td>${{$row->precioUnitario}}</td>
                                    <td>${{$row->precioUnitario*$row->cantidad}}</td>
                                    <td>{{$row->estatus}}</td>
                                    <td>{{$row->updated_at->format('d-m-Y')}}</td>
                                    {{--                                    <td>--}}
                                    {{--                                        <a class="btn btn-success" href="{{route('producto.show',$row->id)}}"--}}
                                    {{--                                           title="Mostrar categoria"><i class="fas fa-solid fa-eye"></i></a>--}}
                                    {{--                                        <a class="btn btn-warning" href="{{route('producto.edit',$row->id)}}"--}}
                                    {{--                                           title="Mostrar categoria a editar"><i class="fas fa-solid fa-pen"></i></a>--}}
                                    {{--                                        <a class="btn btn-danger" href="{{route('producto.delete',$row->id)}}"--}}
                                    {{--                                           title="Eliminar categoria"><i class="fas fa-solid fa-trash"></i></a>--}}
                                    {{--                                    </td>--}}
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
