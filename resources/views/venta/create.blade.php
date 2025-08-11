@extends('adminlte::page')

@section('title', 'Venta > Crear')

@section('content_header')
    <h1>Venta > Crear</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            Agregar venta
        </div>
        <form method="POST" action="{{ env('APP_URL') }}/ventas">
            <fieldset>
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="condicion">Condicion:</label> <br>
                        <select name="condicion" id="condicion">
                            <option selected value="contado">Contado</option>
                            <option value="credito">Credito</option>
                        </select>
                        @error('condicion')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="cliente_id">Cliente</label>
                        <select style="width:300px" name="cliente_id" id="cliente_id">
                            @foreach ($clientes as $key => $cliente)
                                @if ($key == 1)
                                    <option selected value="{{ $cliente->id }}">{{ $cliente->razon_social }}</option>
                                @else
                                    <option value="{{ $cliente->id }}">{{ $cliente->razon_social }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                   <!--Si dejo como hidden me da error-->
                    
                    <div class="form-group">
                        <label for="moneda_id">Moneda</label>
                        <select style="width:300px" name="moneda_id" id="moneda_id">
                            @foreach ($monedas as $key => $moneda)
                                @if ($key == 1)
                                    <option selected value="{{ $moneda->id }}">{{ $moneda->descripcion }}
                                    </option>
                                @else
                                    <option value="{{ $moneda->id }}">{{ $moneda->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('moneda_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="cliente_id">Producto</label>
                        <select style="width:300px" name="producto_id" id="producto_id">
                            @foreach ($productos as $key => $producto)
                                @if ($key == 1)
                                    <option selected value="{{ $producto->id }}">{{ $producto->descripcion }}</option>
                                @else
                                    <option value="{{ $producto->id }}">{{ $producto->descripcion }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('producto_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div hidden>
                        <input id="detalleVenta" name= "detalleVenta" type="text" hidden>
                    </div>
                    <div class="form-group">
                        <label for="monto">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad"
                            class="form-control" placeholder="cantidad" @error('cantidad') is-invalid @enderror>
                        @error('cantidad')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="button" class="btn btn-primary btn-info-2"
                        onClick="agregarProducto('{{ env('APP_URL') }}')">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        Agregar
                    </button>
                    <div>
                        <table class="table table-striped">
                            <thead>
                                <tr>

                                    <th scope="col">Producto</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Precio Venta</th>
                                    <th scope="col">Sub Total</th>
                                    <th scope="col">Eliminar</th>
                                </tr>
                            </thead>

                            <tbody>

                            </tbody>
                        </table>
                    </div>
                    
                        <label  for="monto">Total</label>
                        <input  type="number" id="monto" name="monto" required
                            class="form-control" placeholder="Total" @error('monto') is-invalid @enderror>
                        @error('monto')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
              
                    <div class="card-footer">
                       
                        <div class="float-right">
                            <button type="button" class="btn btn-primary btn-info-2"
                                onClick="redirect(`{{ env('APP_URL') }}/ventas`)">
                                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary btn-info-2">
                                <i class="fa fa-save" aria-hidden="true"></i>
                                Finalizar Venta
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


        $('#cliente_id').select2();
        $('#moneda_id').select2();
        $('#producto_id').select2();

        let detalle = [];

        let total = 0;

        function agregarProducto(p_url) {
            const detalleVenta = document.getElementById("detalleVenta");
            const producto_id = document.getElementById("producto_id");
            const cantidad = document.getElementById("cantidad");
            const monto = document.getElementById("monto");

            let url = `${p_url}/api/productos/${producto_id.value}`;
            fetch(url, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                }).then((response) => response.json())
                .then(data => {
                    const sub_total = data.producto.precio_venta * cantidad.value;

                    const row = {
                        producto: data.producto.descripcion,
                        producto_id: producto_id.value,
                        cantidad: cantidad.value,
                        precio_venta: data.producto.precio_venta,
                        sub_total: sub_total
                    }
                    detalle.push(row);

                    detalleVenta.value = JSON.stringify(detalle);
                    producto_id.value = ""
                    cantidad.value = ""
                    
                    refrescarTabla(detalle);

                    total += sub_total;
                    monto.value = total;
                    total.value = monto;
                })
                .catch(error => {
                    console.log(error);
                });
        }

        const refrescarTabla = (p_detalle) => {
            const tableBody = document.getElementsByTagName('tbody')[0];
            let content = ``;


            if (p_detalle.length) {
                p_detalle.map(row => {
                    content += `<tr>
                        <td>${ row.producto}</td>
                        <td>${ row.cantidad}</td>
                        <td>${ row.precio_venta}</td>
                        <td>${ row.sub_total}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-info-2"
                                title="Eliminar"
                                onClick="eliminarProducto(${row.producto_id})">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
                });

                tableBody.innerHTML = content;
            } else {
                tableBody.innerHTML = `<tr>
                                            <td colspan="5">
                                                <p class="text-center">No hay datos que mostrar</p>
                                            </td>
                                        </tr>`;
            }

        }

        const eliminarProducto = (p_producto_id) =>{
            const detalleVenta = document.getElementById("detalleVenta");
            const datosDetallesVenta = JSON.parse(detalleVenta.value);
            const monto = document.getElementById("monto");

            const newArray = datosDetallesVenta.filter(function(item) {
                if(item.producto_id == p_producto_id){
                    monto.value -= item.sub_total;
                    return false;

                }
                return true;
            });

            detalleVenta.value = JSON.stringify(newArray);

            refrescarTabla(newArray);

            detalle = newArray;
        }
    </script>
@stop