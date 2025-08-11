@extends('adminlte::page')

@section('title', 'Proveedor > Crear')

@section('content_header')
    <h1>Proveedor > Crear</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Agregar proveedor
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/proveedors">
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Razon Social</label>
                        <input type="text" id="razon_social" name="razon_social" minlength="1" maxlength="100" required
                            class="form-control" placeholder="Razon Social">
                        @error('razon_social')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="cedula">Cedula</label>
                        <input type="text" id="cedula" name="cedula" minlength="1" maxlength="20"
                            class="form-control" placeholder="Cedula">
                        @error('cedula')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="ruc">Ruc</label>
                        <input type="text" id="ruc" name="ruc" minlength="1" maxlength="20"
                            class="form-control" placeholder="Ruc">
                        @error('ruc')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="direccion">Direccion</label>
                        <input type="text" id="direccion" name="direccion" minlength="1" maxlength="100"
                            class="form-control" placeholder="Direccion">
                        @error('direccion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="telefono">Telefono</label>
                        <input type="text" id="telefono" name="telefono" minlength="1" maxlength="15"
                            class="form-control" placeholder="Telefono">
                        @error('telefono')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="correo">correo</label>
                        <input type="email" name="correo" id="correo" class="form-control"
                             placeholder="Correo" @error('correo') is-invalid @enderror>
                        @error('correo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <br>
                        <label for="tipo">Tipo</label>
                        <select style="width: 100%" name="tipo" id="tipo">tipo
                            <option selected value="Fisico">Fisico</option>
                            <option value="Fisico">Juridico</option>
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
