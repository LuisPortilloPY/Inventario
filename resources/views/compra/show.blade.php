@extends('adminlte::page')

@section('title', 'Producto > Ver')

@section('content_header')
    <h1>Ventas > Lista</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver Lista de compra
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    
                  
                    <div class="form-group">
                            <label for="proveedor_id">Proveedor</label>
                            <input disabled type="text" name="proveedor_id" id="proveedor_id" class="form-control"
                                value="{{ $proveedores->razon_social }}"
                                @error('proveedor_id') is-invalid @enderror>
                            @error('proveedor_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                    </div>
                   
                    <div class="form-group">
                            <label for="moneda_id">Moneda</label>
                            <input disabled type="text" name="moneda_id" id="moneda_id" class="form-control"
                                value="{{ $monedas->descripcion }}"
                                @error('moneda_id') is-invalid @enderror>
                            @error('moneda_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                    </div>
                    <div class="form-group">
                            <label for="condicion">Condicion</label>
                            <input disabled type="text" name="condicion" id="condicion" class="form-control"
                                value="{{ $compra->condicion }}"
                                @error('condicion') is-invalid @enderror>
                            @error('condicion')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                    </div>
                    <div class="form-group">
                            <label for="fecha">Fecha</label>
                            <input disabled type="text" name="fecha" id="fecha" class="form-control"
                                value="{{ $compra->fecha }}"
                                @error('fecha') is-invalid @enderror>
                            @error('fecha')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                    </div>
                   
                </div>
            </fieldset>
            
        </form>
    </div>

     <!--grilla-->
     <div class="card">
        <div class="card-header">
           <h1> Detalle de la Compra </h1>
        </div>
        <form method="GET" action="{{ env('APP_URL') }}/compras/store">
            <fieldset>
                @csrf
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                            
                            <th scope="col">Producto ID</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Precio venta</th>
                            <th scope="col">Subtotal</th>
                           
                            </tr>
                        </thead>
                        <tbody>
                           
                            @foreach ($detalleCompra as $detalle)
                            <tr>
                                <td>{{ $detalle["producto_id"] }}</td>
                                <td>{{ $detalle["producto"] }}</td>
                                
                                <td>{{ $detalle["precio_venta"] }}</td>
                                <td>{{ $detalle["cantidad"] }}</td>
                                <td>{{$detalle["precio_compra"]*$detalle["cantidad"]}}</th>
                            </tr>
                           @endforeach
                          
                        </tbody>
                    </table>
        
                </div>
                
            
        </form>
        <fieldset>
                <div class="card-footer">
                <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/compras`)">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                            Cancelar
                </button>
                </div>
            </fieldset>
    </div>
    
@stop

@section('css')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/css/buttons.css">
@stop

@section('js')
    <script src="{{ env('APP_URL') }}/js/CRUD.js"></script>
@stop
