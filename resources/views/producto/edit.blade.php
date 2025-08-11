@extends('adminlte::page')

@section('title', 'Producto > Editar')

@section('content_header')
    <h1>producto > Editar {{$producto->id}}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Editar producto
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/productos/{{$producto->id}}">
            @method('PUT')
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $producto->descripcion }}"
                            placeholder="Descripcion" @error('descripcion') is-invalid @enderror>
                        @error('descripcion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="codigo_barra">Codigo de Barra</label>
                        <input type="text" name="codigo_barra" id="codigo_barra" minlength="1" maxlength="50" class="form-control" value="{{ $producto->codigo_barra}}"
                            placeholder="Codigo de barra" @error('codigo_barra') is-invalid @enderror>
                        @error('codigo_barra')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="{{ $producto->stock}}"
                            placeholder="Stock" @error('stock') is-invalid @enderror>
                        @error('stock')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock minimo</label>
                        <input type="text" name="stock_minimo" id="stock_minimo" class="form-control" value="{{ $producto->stock_minimo}}"
                            placeholder="Stock minimo" @error('stock_minimo') is-invalid @enderror>
                        @error('stock_minimo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="fecha_vencimiento">Fecha de vencimiento:</label>
                        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="form-control"
                            placeholder="Fecha Vencimiento" @error('fecha_vencimiento') is-invalid @enderror>
                        @error('fecha_vencimiento')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="precio_compra">Precio Compra</label>
                        <input type="text" name="precio_compra" id="precio_compra" class="form-control" value="{{ $producto->precio_compra}}"
                            placeholder="precio compra" @error('precio_compra') is-invalid @enderror>
                        @error('precio_compra')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="precio_venta">Precio Venta</label>
                        <input type="text" name="precio_venta" id="precio_venta" class="form-control" value="{{ $producto->precio_venta}}"
                            placeholder="precio venta" @error('precio_venta') is-invalid @enderror>
                        @error('precio_venta')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="impuesto_id">Impuesto</label>
                        <select style="width: 100%" name="impuesto_id" id="impuesto_id">
                        @foreach ($impuestos as $key => $impuesto)
                                @if ($producto->impuesto_id == $impuesto->id)
                                    <option selected value="{{ $impuesto->id }}">{{ $impuesto->descripcion }}</option>
                                @else
                                    <option value="{{ $impuesto->id }}">{{ $impuesto->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('impuesto_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="marca_id">Marca</label>
                        <select style="width: 100%" name="marca_id" id="marca_id">
                        @foreach ($marcas as $key => $marca)
                                @if ($producto->marca_id == $marca->id)
                                    <option selected value="{{ $marca->id }}">{{ $marca->descripcion }}</option>
                                @else
                                    <option value="{{ $marca->id }}">{{ $marca->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('marca_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="subcategoria_id">Sub categoría</label>
                        <select style="width: 100%" name="subcategoria_id" id="subcategoria_id">
                        @foreach ($subcategorias as $key => $subcategoria)
                                @if ($producto->subcategoria_id == $subcategoria->id)
                                    <option selected value="{{ $subcategoria->id }}">{{ $subcategoria->descripcion }}</option>
                                @else
                                    <option value="{{ $subcategoria->id }}">{{ $subcategoria->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('subcategoria_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="medida_id">Unidad de medida</label>
                        <select style="width: 100%" name="medida_id" id="medida_id">
                        @foreach ($medidas as $key => $medida)
                                @if ($producto->medida_id == $medida->id)
                                    <option selected value="{{ $medida->id }}">{{ $medida->descripcion }}</option>
                                @else
                                    <option value="{{ $medida->id }}">{{ $medida->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('medida_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                    <button type="button" class="btn btn-primary btn-info-2"
                            onClick="redirect(`{{ env('APP_URL') }}/productos`)">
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

         $('#impuesto_id').select2({
            theme: "bootstrap4",
            width: 'resolve'
        });
        $('#marca_id').select2({
            theme: "bootstrap4",
            width: 'resolve'
        });
        $('#subcategoria_id').select2({
            theme: "bootstrap4",
            width: 'resolve'
        });
        $('#medida_id').select2({
            theme: "bootstrap4",
            width: 'resolve'
        });
    </script>
@stop
