@extends('adminlte::page')

@section('title', 'Impuestos > Ver')

@section('content_header')
    <h1>Impuestos > Ver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver Impuesto
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                    <label for="descripcion">ID</label>
                        <input type="text" id="id" class="form-control" value="{{ $impuesto->id }}"
                        onlyread><br>
                        <label for="descripcion">Descripcion</label>
                        <input type="text" id="descripcion" class="form-control" value="{{ $impuesto->descripcion }}"
                            placeholder="Descripcion"><br>
                        <label for="porcentaje">Porcentaje</label>
                        <input type="text" id="porcentaje" class="form-control" value="{{ $impuesto->porcentaje }}"
                            placeholder="porcentaje">
                            
                    </div>

                </div>
            </fieldset>
            <fieldset>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/impuestos`)">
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
