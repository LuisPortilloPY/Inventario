@extends('adminlte::page')

@section('title', 'Ventas > Ver')

@section('content_header')
    <h1>Ventas > Lista</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver Lista de Venta
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                        <label for="producto_id">Fecha</label>
                        <input type="text" id="producto_id" class="form-control" value="{{ $venta->fecha }}">
                    </div>
                    <div class="form-group">
                        <label for="condicion">Condicion</label>
                        <input type="text" id="condicion" class="form-control" value="{{ $venta->condicion }}"
                            placeholder="Condicion">
                    </div>
                    <div class="form-group">
                        <label for="precio_venta">Cliente</label>
                        <input type="text" id="cliente" class="form-control"
                            value="{{ $clientes->razon_social }}" placeholder="Cliente">
                    </div>

                    
                    <div class="form-group">
                        <label hidden for="moneda">Monto</label>
                        <input hidden type="text" name="monto" id="monto" class="form-control"
                            value=" {{ $venta->monto }}" placeholder="Monto">
                    </div>

                    <div class="form-group">
                        <label for="moneda">Moneda</label>
                        <input type="text" name="moneda" id="moneda" class="form-control"
                            value=" {{ $monedas->descripcion }}" placeholder="Moneda">
                    </div>

                    </div>

                </div>
            </fieldset>
            <div>                
                <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Producto</th>    
                                <th scope="col">Cantidad</th>    
                                <th scope="col">Precio Venta</th>
                                <th scope="col">Total</th>                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detalleventa as $detalle)
                            <tr>
                                <td>{{$detalle["producto"]}}</td>
                                <td>{{$detalle["cantidad"]}}</td>
                                <td>{{$detalle["precio_venta"]}}</td>
                                <td>{{ $venta->monto }}</td>
                                
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <fieldset>
                            <div class="card-footer">
                            <button type="button" class="btn btn-primary btn-info-2"
                                onClick="redirect(`{{ env('APP_URL') }}/ventas`)">
                                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                Cancelar
                            </button>
                        </div>
            </fieldset>
            </div>
            
        </form>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/css/buttons.css">
@stop

@section('js')
    <script src="{{ env('APP_URL') }}/js/CRUD.js"></script>
@stop