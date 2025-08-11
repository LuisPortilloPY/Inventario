@extends('adminlte::page')

@section('title', 'Producto > Ver')

@section('content_header')
    <h1>Productos > Ver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Ver Producto
        </div>
        <form>
            <fieldset disabled>
                <div class="card-body">
                    <div class="form-group">
                        <label for="descripcion">Descripcion</label>
                        <input disabled type="text" name="descripcion" id="descripcion" class="form-control"
                            value="{{ $producto->descripcion }}" placeholder="Descripcion"
                            @error('descripcion') is-invalid @enderror>
                        @error('descripcion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="codigo_barra">Codigo de Barra</label>
                        <input disabled type="text" name="codigo_barra" id="codigo_barra" class="form-control"
                            value="{{ $producto->codigo_barra }}" placeholder="Codigo de barra"
                            @error('codigo_barra') is-invalid @enderror>
                        @error('codigo_barra')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input disabled type="number" name="stock" id="stock" class="form-control"
                            value="{{ $producto->stock }}" placeholder="Stock" @error('stock') is-invalid @enderror>
                        @error('stock')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock minimo</label>
                        <input disabled type="text" name="stock_minimo" id="stock_minimo" class="form-control"
                            value="{{ $producto->stock_minimo }}" placeholder="Stock minimo"
                            @error('stock_minimo') is-invalid @enderror>
                        @error('stock_minimo')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="precio_compra">Precio Compra</label>
                        <input disabled type="text" name="precio_compra" id="precio_compra" class="form-control"
                            value="{{ $producto->precio_compra }}" placeholder="precio compra"
                            @error('precio_compra') is-invalid @enderror>
                        @error('precio_compra')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="precio_venta">Precio Venta</label>
                        <input disabled type="text" name="precio_venta" id="precio_venta" class="form-control"
                            value="{{ $producto->precio_venta }}" placeholder="precio venta"
                            @error('precio_venta') is-invalid @enderror>
                        @error('precio_venta')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group" hidden>
                        <label for="precio_venta">Estado:</label>
                        <select disabled name="estado" id="estado" class="col-12">
                            <option selected value="activo">Activo</option>
                        </select>
                        @error('estado')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="impuesto_id">Impuesto</label>
                        <select disabled name="impuesto_id" id="impuesto_id">tipo
                            @foreach ($impuestos as $key => $impuesto)
                                @if ($producto->impuesto_id == $impuesto->id)
                                    <option selected value="{{ $impuesto->id }}">{{ $impuesto->descripcion }}
                                    </option>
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
                        <select disabled name="marca_id" id="marca_id">tipo
                            @foreach ($marcas as $key => $marca)
                                @if ($producto->marca_id == $marca->id)
                                    <option selected value="{{ $marca->id }}">{{ $marca->descripcion }}
                                    </option>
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
                        <label for="subcategoria_id">Tipo</label>
                        <select disabled name="subcategoria_id" id="subcategoria_id">tipo
                            @foreach ($subcategorias as $key => $subcategoria)
                                @if ($producto->subcategoria_id == $subcategoria->id)
                                    <option selected value="{{ $subcategoria->id }}">
                                        {{ $subcategoria->descripcion }}</option>
                                @else
                                    <option value="{{ $subcategoria->id }}">{{ $subcategoria->descripcion }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('subcategoria_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="medida_id">Unidad de medida</label>
                        <select disabled name="medida_id" id="medida_id">tipo
                            @foreach ($medidas as $key => $medida)
                                @if ($producto->medida_id == $medida->id)
                                    <option selected value="{{ $medida->id }}">{{ $medida->descripcion }}
                                    </option>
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
            </fieldset>
            <fieldset>
                <div class="card-footer">
                    <button type="button" class="btn btn-primary btn-info-2"
                        onClick="redirect(`{{ env('APP_URL') }}/productos`)">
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
