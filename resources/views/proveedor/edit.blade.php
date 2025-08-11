@extends('adminlte::page')

@section('title', 'proveedor > Editar')

@section('content_header')
    <h1>proveedor > Editar</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Editar proveedor
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/proveedors/{{ $proveedor->id }}">
            @method('PUT')
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="razon_social">Razon Social</label>
                        <input type="text" name="razon_social" id="razon_social" class="form-control" required
                            value="{{ $proveedor->razon_social }}" placeholder="Razon Social"
                            @error('razon_social') is-invalid @enderror>
                        <br>
                        @error('razon_social')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <label for="cedula">Cedula</label>
                        <input type="text" name="cedula" id="cedula" class="form-control"
                            value="{{ $proveedor->cedula }}" placeholder="Cedula" @error('cedula') is-invalid @enderror>
                        @error('cedula')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="ruc">Ruc</label>
                        <input type="text" name="ruc" id="ruc" class="form-control"
                            value="{{ $proveedor->ruc }}" placeholder="Ruc" @error('ruc') is-invalid @enderror>
                        @error('ruc')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="direccion">Direccion</label>
                        <input type="text" name="direccion" id="direccion" class="form-control"
                            value="{{ $proveedor->direccion }}" placeholder="Direccion"
                            @error('direccion') is-invalid @enderror>
                        @error('direccion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="telefono">Telefono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control"
                            value="{{ $proveedor->telefono }}" placeholder="Telefono"
                            @error('telefono') is-invalid @enderror>
                        @error('telefono')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="correo">correo</label>
                        <input type="email" name="correo" id="correo" class="form-control"
                            value="{{ $proveedor->correo }}" placeholder="Correo" @error('correo') is-invalid @enderror>
                        @error('correo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo">tipo
                            <option  value="Fisico" {{$proveedor->tipo == 'Fisico' ? "selected" : ""}}">Fisico</option>
                            <option value="Juridico" {{$proveedor->tipo == 'Juridico' ? "selected" : ""}}">Juridico</option>
                        </select>
                        @error('tipo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/proveedors`)">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary btn-info-2">
                            <i class="fa fa-save" aria-hidden="true"></i>
                            Guardar
                        </button>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ env('APP_URL') }}/css/buttons.css">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/vendor/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{ env('APP_URL') }}/vendor/select2-bootstrap4-theme/select2-bootstrap4.min.css">
@stop

@section('js')
    <script src="{{ env('APP_URL') }}/vendor/select2/js/select2.full.min.js"></script>
    <script src="{{ env('APP_URL') }}/js/CRUD.js"></script>
    <script>
        @if (isset($mensaje) && $mensaje != '')
            toast('Aviso', $mensaje);
        @endif

        $('#tipo').select2({
            theme: "bootstrap4",
            width: 'resolve'
        });
    </script>
@stop
