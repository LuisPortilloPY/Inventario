@extends('adminlte::page')

@section('title', 'cliente > Ver')

@section('content_header')
    <h1>cliente > Ver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver cliente
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                    <label for="razon_social">ID</label>
                        <input type="text" id="id" class="form-control" value="{{ $cliente->id }}"
                        onlyread><br>
                        <label for="razon_social">Razon Social</label>
                        <input type="text" id="razon_social" class="form-control" value="{{ $cliente->razon_social }}"
                            placeholder="Razon Social"><br>
                            <label for="cedula">Cedula</label>
                        <input type="text" id="cedula" class="form-control" value="{{ $cliente->cedula }}"
                            placeholder="cedula"><br>
                            <label for="ruc">Ruc</label>
                        <input type="text" id="ruc" class="form-control" value="{{ $cliente->ruc }}"
                            placeholder="Ruc"><br>
                            <label for="direccion">Direccion</label>
                        <input type="text" id="direccion" class="form-control" value="{{ $cliente->direccion }}"
                            placeholder="direccion"><br>
                            <label for="telefono">Telefono</label>
                        <input type="text" id="telefono" class="form-control" value="{{ $cliente->telefono }}"
                            placeholder="Telefono"><br>
                            <label for="tipo">Tipo</label>
                        <input type="text" id="tipo" class="form-control" value="{{ $cliente->tipo }}"
                            placeholder="Tipo">
                    </div>

                </div>
            </fieldset>
            <fieldset>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/clientes`)">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                            Cancelar
                        </button>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/css/buttons.css">
@stop

@section('js')
    <script src="{{ env('APP_URL') }}/js/CRUD.js"></script>
@stop
