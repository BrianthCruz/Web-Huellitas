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
                <h1 class="m-0">Carrito</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Carrito</a></li>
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
                                <th>Comprar</th>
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
                                    <td><input class="comprar" type="checkbox" name="comprar[]" value="{{$row->id}}"></td>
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

                    <div class="card-header" id="calculo" style="text-align: -webkit-right">
                        <ul style="text-align: end; margin:1rem" id="totalComprarContainer">
                            <h4>Total a pagar: $<span id="totalCompra">0</span></h4>
                        </ul>
                        <ul style="margin:0;">
                            <button onclick="mostrar()" type="button" style="display: none" href="" class="btn btn-primary" id="btnComprar">
                                <i class="fas fa-solid fa-shopping-cart" >
                                    Comprar</i></button>
                        </ul>
                    </div>

                    <div class="card-footer" id="pago" style="display: none;">

                        {!!Form::open(['route' => 'carrito.buy', 'method' => 'post']) !!}
                        <input type="hidden" id="arrayId" name="arrayId" value="">
                        <fieldset style="margin-left: 2rem">
                            <legend>Datos para el pago</legend>
                            <div class="row">
                                <div class="col-lg-3">
                                    {!! Form::UTTextMay('nombreTitular','Nombre titular tarjeta','Ingresa el titular de la tarjeta', null, $errors, 50, true) !!}
                                </div>
                                <div class="col-lg-3">
                                    {!! Form::UTNumeric('num_card','Número de tarjeta','Ingresa los 16 dígitos de tu tarjeta bancaria', null, $errors, 16, true) !!}
                                </div>
                                <div class="col-lg-3">
                                    {!! Form::UTDate('fechaVencimiento','Fecha vencimiento','Ingresa la fecha de vencimiento de tu tarjeta bancaria', null, $errors, 5, true) !!}
                                </div>
                                <div class="col-lg-3">
                                    {!! Form::UTCode('cvv','CVV','Ingresa el cvv de tu tarjeta', $errors, 3) !!}
                                </div>
                            </div>
                            <div class="container">
                                <div>
                                    <h4 style="display: flex; justify-content: end">Total a pagar: $<span id="total">0</span></h4>
                                    <h4 style="display: flex; justify-content: end">Cantidad de articulos: <span id="productos"></span> </h4>
                                </div>
                                <div  style="text-align: -webkit-right">
                                    <button type="button" class="btn btn-danger" onclick="cancelar()">Cancelar</button>
                                    <button type="submit" class="btn btn-success">Pagar</button>
                                </div>
                            </div>

                        </fieldset>

                        <div class="col-lg-4" style="text-align: -webkit-right">

                        </div>
                        {!!Form::close() !!}

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let aux = document.getElementById('arrayId');
        var div = document.getElementById('pago');
        var div2 = document.getElementById('calculo');
        const checkboxes = document.querySelectorAll('.comprar');
        const btnComprar = document.getElementById('btnComprar');

        function cancelar(){
            div.style.display = "none";
            div2.style.display = "block";
            checkboxes.forEach(function (checkbox){
                checkbox.disabled = false;
            })
        }
        function mostrar(){
            let totalCompra = 0;
            checkboxes.forEach(function(checkbox){
                if(checkbox.checked){
                    const row = checkbox.closest('tr');
                    const total = parseFloat(row.getAttribute('data-total'));

                    totalCompra += total;
                }
            })
            if(totalCompra>0){
                checkboxes.forEach(function(checkbox){
                    div.style.display = "block";
                    div2.style.display = "none";
                    checkbox.disabled = true;
                })
            }

        }

        document.addEventListener('DOMContentLoaded', function() {
            const totalCompraSpan = document.getElementById('totalCompra');
            const totalPagoSpan = document.getElementById('total');
            const cantidadSpan = document.getElementById('productos');

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    let totalCompra = 0;
                    let seleccionados = [];
                    let cantidadTotal = 0;
                    checkboxes.forEach(function(checkbox) {
                        if (checkbox.checked) {
                            console.log(checkbox);
                            const row = checkbox.closest('tr');
                            const total = parseFloat(row.getAttribute('data-total'));
                            const cantidad = parseInt(row.getAttribute('data-cantidad'));
                            totalCompra += total;
                            cantidadTotal += cantidad;
                            seleccionados.push(checkbox.value);
                        }
                    });
                    aux.value = JSON.stringify(seleccionados);
                    if(totalCompra>0){
                        btnComprar.style.display = "block";
                    }
                    else {
                        btnComprar.style.display = "none";
                    }
                    totalCompraSpan.textContent = totalCompra.toFixed(2);
                    totalPagoSpan.textContent = totalCompra.toFixed(2);
                    cantidadSpan.textContent = cantidadTotal;
                });
            });
        });
    </script>
@endsection
