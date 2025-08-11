@extends('adminlte::page')

@section('title', 'Marcas > Ver')

@section('content_header')
    <h1>Marcas > Ver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver Marca
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" id="descripcion" class="form-control" value="{{ $marca->descripcion }}"
                            placeholder="Descripcion">
                    </div>
                    <div class="form-group">
                        <label for="simbolo">Simbolo</label>
                        <input type="text" name="simbolo" id="simbolo" class="form-control" value="{{ $marca->simbolo }}"
                            placeholder="simbolo" @error('simbolo') is-invalid @enderror>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <div class="card-footer">
                    <button type="button" class="btn btn-primary btn-info-2"
                        onClick="redirect(`{{ env('APP_URL') }}/marcas`)">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        Cancelar
                    </button>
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
