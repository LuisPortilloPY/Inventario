@extends('adminlte::page')

@section('title', 'Unidades de medidas > Editar')

@section('content_header')
    <h1>Unidad de medida > Editar</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Editar Unidad de medida
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/medidas/{{$medida->id}}">
            @method('PUT')
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $medida->descripcion }}"
                            placeholder="Descripcion" @error('descripcion') is-invalid @enderror>
                            <br>
                            @error('descripcion')
                      
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                            <label for="simbolo">Simbolo</label>
                            <input type="text" name="simbolo" id="simbolo" class="form-control" value="{{ $medida->simbolo }}"
                            placeholder="simbolo" @error('simbolo') is-invalid @enderror>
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
