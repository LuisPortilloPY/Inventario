@extends('adminlte::page')

@section('title', 'Monedas > Editar')

@section('content_header')
    <h1>Marca > Editar {{$moneda->descripcion}}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Editar marca
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/monedas/{{$moneda->id}}">

            @method('PUT')
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $moneda->descripcion }}"
                            placeholder="Descripcion" @error('descripcion') is-invalid @enderror>
                        @error('descripcion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="simbolo">Simbolo</label>
                        <input type="text" name="simbolo" id="simbolo" class="form-control" value="{{ $moneda->simbolo }}"

                            placeholder="simbolo" @error('simbolo') is-invalid @enderror>
                        @error('simbolo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                    <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/monedas`)">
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
