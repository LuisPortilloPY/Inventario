@extends('adminlte::page')

@section('title', 'Categorias > Ver')

@section('content_header')
    <h1>Categorias > Ver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver categoria
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" id="descripcion" class="form-control" value="{{ $categoria->descripcion }}"
                            placeholder="Descripcion">
                    </div>

                </div>
            </fieldset>
            <fieldset>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/categorias`)">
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
