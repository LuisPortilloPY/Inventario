@extends('adminlte::page')

@section('title', 'Unidades de medidas > Crear')

@section('content_header')
    <h1>Unidad de medida > Crear</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Agregar Unidad de medida
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/medidas">
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                            <label for="descripcion">Descripcion</label>
                            <input type="text" id="descripcion" name="descripcion" minlength="1" maxlength="100" required
                            class="form-control" placeholder="Descripcion">
                            @error('descripcion')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <br>
                            <label for="simbolo">Simbolo</label>
                            <input type="text" id="simbolo" name="simbolo" minlength="1" maxlength="20" required
                            class="form-control" placeholder="Simbolo">
                            @error('simbolo')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/medidas`)">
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
@stop

@section('js')
    <script src="{{ env('APP_URL') }}/js/CRUD.js"></script>
    <script>
        @if (isset($mensaje) && $mensaje != '')
            toast('Aviso', $mensaje);
        @endif
    </script>
@stop
