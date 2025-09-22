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
                <h1 class="m-0">Cliente</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li  class="breadcrumb-item">Cliente</li>
                    <li  class="breadcrumb-item">Principal</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card">
        <div class="card-header">
            <ul style="text-align: end; margin:0;">
            </ul>
        </div>
        <div class="card-body" style="padding-top: 0">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-lg-5 col-sm-5 col-12">
                                <h6>{{$data->total()}} clientes encontradas <br>
                                    Página {{($data->total()==0)? '0' : $data->currentPage()}}
                                    de {{$data->lastPage()}} <br>Marca por página
                                    {{($data->total()==0) ? '0' : $data->perPage()}}</h6>
                            </div>
                            <div class="col-lg-7 col-sm-7 col-12">
                                <form action="{{route('cliente.index')}}" method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search" value="{{($search)}}"
                                               placeholder="Buscar">
                                        <span class="input-group-text">
                                            <button style="background-color: #FFC40A; border-color:#FFC40A;color: #341C48; font-weight: 900" class="btn btn-primary" type="submit">Buscar</button>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electronico</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{$row->nombre .' '.$row->primerApellido.' '.$row->segundoApellido}}</td>
                                    <td>{{$row->email}}</td>
                                    <td>
                                        <a class="btn btn-success iconb" href="{{route('cliente.show',$row->id)}}"
                                           title="Mostrar marca"><i class="fas fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $data->setPath(route('cliente.index'))->appends(Request::except('page'))->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
