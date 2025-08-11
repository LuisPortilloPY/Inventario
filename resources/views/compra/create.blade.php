@extends('adminlte::page')

@section('title', 'Compra> Crear')

@section('content_header')
    <h1>Compra > Crear</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-sm-6">
            <div class="card">
                <div class="card-header">
                    Agregar compra
                </div>
                <form method="POST" action="{{ env('APP_URL') }}/compras">
                    <fieldset>

                        @csrf
                        <div class="card-body" style="width: 18rem;">
                            <div class="form-group">
                                <label for="proveedor_id">Proveedor:</label>
                                <select name="proveedor_id" id="proveedor_id">tipo
                                    @foreach ($proveedores as $key => $proveedor)
                                   
                                        @if ($key == 0)
                                        <option selected value="">Elegir Proveedor</option>
                                            <option value="{{ $proveedor->id }}">{{ $proveedor->razon_social }}
                                            </option>
                                        @else
                                            <option value="{{ $proveedor->id }}">{{ $proveedor->razon_social }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('proveedor_id')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="moneda_id">Moneda:</label>
                                <select name="moneda_id" id="moneda_id">tipo
                                    @foreach ($monedas as $key => $moneda)
                                        @if ($key == 0)
                                        <option selected value="">Elegir Moneda</option>
                                            <option value="{{ $moneda->id }}">{{ $moneda->descripcion }}</option>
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
                                <label for="condicion">Condicion:</label>
                                <select name="condicion" id="condicion">
                                    <option value="Contado">Contado</option>
                                    <option value="Financiado">Financiado</option>
                                </select>
                                @error('condicion')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                        <input type="text" id="detalleCompra" name="detalleCompra">
                        <div class="card-footer">
                            <div class="float-right">
                                <button type="submit" class="btn btn-primary btn-info-2">
                                    <i class="fa fa-save" aria-hidden="true"></i>
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="card">
                <div class="card-header">
                    Detalle de la compra
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="producto_id">Producto:</label>
                        <select name="producto_id" id="producto_id" required>tipo
                            @foreach ($productos as $key => $producto)
                                @if ($key == 0)
                                    <option selected value="{{ $producto->id }}"> {{ $producto->descripcion }} </option>
                                @else
                                    <option value="{{ $producto->id }}"> {{ $producto->descripcion }} </option>
                                @endif
                            @endforeach
                        </select>

                        @error('producto_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="cantidad">Cantidad:</label>
                        <input type="number" id="cantidad" name="cantidad" required class="form-control"
                            placeholder="Cantidad" @error('cantidad') is-invalid @enderror>
                        @error('cantidad')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="precio_compra">Precio compra:</label>
                        <input type="number" id="precio_compra" name="precio_compra" required class="form-control"
                            placeholder="Precio compra" @error('precio_compra') is-invalid @enderror>
                        @error('precio_compra')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="precio_venta">Precio venta:</label>
                        <input type="number" id="precio_venta" name="precio_venta" required class="form-control"
                            placeholder="Precio venta" @error('precio_venta') is-invalid @enderror>
                        @error('precio_venta')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-right">
                        <button type="button" onclick="agregarDetalle();" class="btn btn-primary btn-info-2">
                            <i class="fa fa-save" aria-hidden="true"></i>
                            Agregar compra
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!--grilla-->

    <div class="card">
        <div class="card-header">
            <h1> Lista de Compra </h1>
        </div>
        <div class="card-body">
            <table class="table" id="mytable">
                <thead>
                    <tr>
                        <th scope="col">Producto ID</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Precio compra</th>
                        <th scope="col">Precio venta</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Borrar</th>
                    </tr>
                </thead>
                <tbody>

                <tfoot>
                    <th>Total:</th>
                    <th><input type="text" name="monto" id="monto"  requiered disabled>
                       
                </tfoot>
                </tbody>
            </table>

        </div>



        <div class="card-footer">
            <div class="float-right">
                <button type="button" class="btn btn-primary btn-info-2"
                    onClick="redirect(`{{ env('APP_URL') }}/compras`)">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    Cancelar
                </button>

            </div>
        </div>
    </div>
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

        var detalle = [];
        let total = 0;
        
        $('#producto_id').select2();
        $('#proveedor_id').select2();
        $('#moneda_id').select2();

        function agregarDetalle() {
            const detalleCompra = document.getElementById("detalleCompra");
            const producto_id = document.getElementById("producto_id");
            const producto = producto_id.options[producto_id.selectedIndex].text;
            const cantidad = document.getElementById("cantidad");
            const precio_compra = document.getElementById("precio_compra");
            const precio_venta = document.getElementById("precio_venta");
            const monto = document.getElementById("monto");
            
            
            const row = {
                producto_id: producto_id.value,
                producto: producto,
                cantidad: cantidad.value,
                precio_compra: precio_compra.value,
                precio_venta: precio_venta.value,
                subtotal: cantidad.value * precio_compra.value,
            }

            const subtotal= cantidad.value * precio_compra.value;
        
            detalle.push(row)

            producto_id.value = ""
            cantidad.value = ""
            precio_compra.value = ""
            precio_venta.value = ""
            detalleCompra.value = JSON.stringify(detalle);
            
        

            refrescarTabla(detalle);
            
            total += subtotal;
            monto.value = total;
            total.value = monto;
               
        
        }

        const refrescarTabla = (p_detalle) => {
            const tableBody = document.getElementsByTagName('tbody')[0];
            let content = ``;


            if (p_detalle.length) {
                p_detalle.map(row => {
                    content += `<tr>`;


                    content += `<td>${ row.producto_id}</td>`;
                    content += `<td>${ row.producto}</td>`;
                    content += `<td>${ row.cantidad}</td>`;
                    content += `<td>${ row.precio_compra}</td>`;
                    content += `<td>${ row.precio_venta}</td>`;
                    content += `<td>${ row.subtotal}</td>`;
                   

                    content += `<td>


            <button type="button" class="borrar btn btn-width dropdown-item" data-toggle="tooltip"
                    data-placement="top" title="Eliminar" onClick="eliminarTabla({{ '${row.producto_id}' }})">
                    <i class="fa fa-trash"></i>
                </button>

                                </td>`;
                    content += `</tr>`;
                   


                });

                tableBody.innerHTML = content;
            } else {
                tableBody.innerHTML = `<tr>
                                            <td colspan="7">
                                                <p class="text-center">No hay datos que mostrar</p>
                                            </td>
                                        </tr>`;
            }
        }

        const eliminarTabla = (id)=>{


            const detalleCompra = document.getElementById("detalleCompra");
            const datosDetallesCompra = JSON.parse(detalleCompra.value);
            const monto = document.getElementById("monto");

            const newArray = datosDetallesCompra.filter(function(item) {
                if(item.producto_id == id){
                    monto.value -= item.subtotal;
                    return false;

                }
                return true;
            });

            detalleCompra.value = JSON.stringify(newArray);

            refrescarTabla(newArray);

            detalle = newArray;

        }
    </script>
@stop