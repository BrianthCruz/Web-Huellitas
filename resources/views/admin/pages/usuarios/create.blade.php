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
                <h1 class="m-0">Usuarios</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li  class="breadcrumb-item">Usuarios</li>
                    <li  class="breadcrumb-item">Nuevo registro</li>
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

                {!!Form::open(['route' => 'user.store', 'method' => 'post']) !!}

                <div class="col-lg-12 col-sm-12 col-12">
                    <fieldset>
                        <legend>Datos personales</legend>
                        <div class="row">
                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('nombre', 'Nombre del usuario', 'Nombre del usuario a registrar', null, $errors, 40, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('pApellido', 'Primer apellido del usuario', 'Primer apellido del usuario a registrar', null, $errors, 30, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTTextOnly('sApellido', 'Segundo apellido del usuario', 'Segundo apellido del usuario a registrar', null, $errors, 30, false) !!} <!-- Este campo debe ser opcional por eso el valor es false -->
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTEmail('email', 'Correo electrónico', 'Correo electrónico del usuario a registrar', null, $errors, 50, true) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTPassword('password', 'Contraseña', 'Contraseña del usuario a registrar mínimo 8 caracteres', $errors, 8, 10) !!}
                            </div>

                            <div class="col-lg-4 col-sm-4 col-12">
                                {!! Form::UTList('rol', 'Tipo de usuario', 'Permisos para acceder al sistema', $roles, null , $errors, true) !!}
                            </div>
                        </div>

                        <div class="row" style="float: right;">
                            <a style="margin: 1rem;" type="button" href="{{route('user.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fas fa-solid fa-backward"></i></a>
                            <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Registrar usuario"><i class="fas fa-solid fa-check-circle"></i></button>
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
@endsection()
