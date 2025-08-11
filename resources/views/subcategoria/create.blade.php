@extends('adminlte::page')

@section('title', 'Unidades de subcategorias > Crear')

@section('content_header')
    <h1>Sub-Categoria > Crear</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Agregar Sub-Categoria
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/subcategorias">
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
                    </div>
                    <div class="form-group">
                            <label for="categoria_id">Tipo</label>
                            <select name="categoria_id" id="categoria_id">tipo
                                @foreach ($categorias as $key => $categoria )
                                    @if ($key == 1)
                                        <option selected value="{{$categoria->id}}">{{$categoria->descripcion}}</option>
                                    @else
                                        <option value="{{$categoria->id}}">{{$categoria->descripcion}}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('categoria_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/subcategorias`)">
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

        $('#categoria_id').select2();
    </script>
@stop
