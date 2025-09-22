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
                <h1 class="m-0">Categoria</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Categoria</a></li>
                    <li class="breadcrumb-item active">Editar categoria</li>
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

                {!!Form::model($categoria, ['route' => ['categoria.update', $categoria->id], 'method'=>'put']) !!}

                <div class="col-lg-12 col-sm-12 col-12">
                    <fieldset>
                        <legend>Datos de la categoria</legend>
                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-6">
                                {!! Form::UTTextOnly('nombre', 'Nombre de la categoria', 'Nombre de la categoria a registrar', $categoria->nombre, $errors, 40, true) !!}
                            </div>

                            <div class="col-lg-6 col-sm-6 col-6">
                                {!! Form::UTTextOnly('descripcion', 'Descripción de la categoria', 'Descripción de la categoria a registrar', $categoria->descripcion, $errors, 250, true) !!}
                            </div>

                        </div>

                        <div class="row" style="float: right;">
                            <a style="margin: 1rem;" type="button" href="{{route('categoria.index')}}" class="btn btn-dark" title="Regresar vista principal"><i class="fas fa-solid fa-backward"></i></a>
                            <button style="margin: 1rem;" type="submit" class="btn btn-success" title="Actualizar datos"><i class="fas fa-solid fa-check-circle"></i></button>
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
