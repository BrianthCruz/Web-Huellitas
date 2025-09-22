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
                <h1  class="m-0">Configuración</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li  class="breadcrumb-item">Usuario {{($user->name)}}</li>
                    <li  class="breadcrumb-item">Mostrar Usuario</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div>
@endsection
@section('contenido')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 col-sm-12 col-12">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                            </tr>
                            <td>{{($user->name)}}</td>
                            <td>{{($user->email)}}</td>
                            </tr>
                            </thead>
                        </table>
                        <a class="btn btn-secondary" title="Volver" href="{{route('home')}}">
                            <i class="fas fa-solid fa-arrow-circle-left"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
