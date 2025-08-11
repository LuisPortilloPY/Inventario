@extends('adminlte::page')

@section('title', 'Apertura y cierre de cajas > Crear')

@section('content_header')
    <h1>Abrir Caja</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Abrir Caja
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/apertura_cierre_cajas">
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <label for="caja_id">Caja</label>
                            <select name="caja_id" id="caja_id" class="js-example-responsive" style="width: 100%" required>
                                @foreach ($cajas as $key => $caja)
                                    style="width: 100%">
                                    @if ($key == 0)
                                        <option selected value="{{ $caja->id }}">{{ $caja->descripcion }}</option>
                                    @else
                                        <option value="{{ $caja->id }}">{{ $caja->descripcion }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('caja_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="user_id">Usuario</label>
                            <select name="user_id" id="user_id" class="js-example-responsive" style="width: 100%" required>
                                @foreach ($usuarios as $key => $usuario)
                                    @if ($key == 0)
                                        <option selected value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                                    @else
                                        <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="monto_incial">Monto Inicial</label>
                            <input type="text" id="monto_incial" name="monto_incial" minlength="1" maxlength="50"
                                required class="form-control" placeholder="monto_incial"
                                @error('monto_incial') is-invalid @enderror>
                            @error('monto_incial')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="card-footer">
                            <div class="float-right">
                                <button type="button" class="btn btn-primary btn-info-2"
                                    onClick="redirect(`{{ env('APP_URL') }}/apertura_cierre_cajas`)">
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

        $('#caja_id').select2({
            width: 'resolve'
        });
        $('#user_id').select2({
            width: 'resolve'
        });
    </script>
@stop
