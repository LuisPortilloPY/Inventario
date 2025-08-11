<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Http\Requests\StoreCompraRequest;
use App\Http\Requests\UpdateCompraRequest;
use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Moneda;
use App\Models\DetalleCompra;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $compra = new Compra();
        $compras = $compra->getAll();

        $comprasPaginados = $this->paginate($compras, env('ITEMS_POR_PARGINA'), 1);


        foreach ($comprasPaginados as $compra) {
            $compra->proveedor = $compra->proveedor()->get()->first()->razon_social;
            $compra->moneda = $compra->moneda()->get()->first()->descripcion;

        }

        return view('compra.index', ['datos' => $comprasPaginados->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $compra = new Compra();
        $detallecompra = new DetalleCompra();
        $proveedor = new Proveedor();
        $producto = new Producto();
        $moneda = new Moneda();


        $compras = $compra->getAll();
        $detallecompras = $detallecompra->getAll();
        $proveedores = $proveedor->getAll();
        $productos = $producto->getAll();
        $monedas = $moneda->getAll();


        return view('compra.create', ['proveedores' => $proveedores, 'productos' => $productos, 'monedas' => $monedas]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCompraRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCompraRequest $request)
    {
        $compra = new Compra();
        $producto = new Producto();
        $detallecompra = new DetalleCompra();

        try {
            $data = $request->all();
            unset($data["_token"]);
        //Poner las cosas de compras en este array
            $compraData =  ['proveedor_id'=>$data['proveedor_id'],'fecha'=>$this->getFechaHoraActual(),
                        'condicion'=>$data['condicion'],
                        'moneda_id'=>$data['moneda_id'],
                        'estado'=>'Activo'
                    ];

            $compra_id = $compra->InsertarObtenerId($compraData);
            $datosDetalleCompra = json_decode($data["detalleCompra"],true);

            foreach ($datosDetalleCompra as $detalle){
                $cantidadActual = $producto->getById($detalle["producto_id"])->get()->first()->stock;

               $datosProductos = [

                "precio_compra"=> $detalle["precio_compra"],
                "precio_venta"=> $detalle["precio_venta"],
                "stock"=> $detalle["cantidad"]+$cantidadActual
               ];
               $producto->actualizar($detalle["producto_id"],$datosProductos);
               $detalle['compra_id']= $compra_id;
               unset($detalle["producto"]);
               unset($detalle["subtotal"]);


                $detallecompra->insertar($detalle);
            }

                return redirect()->route('compras.index');
            } catch (\Throwable $th) {

                return redirect()->back()->with('message', 'Ocurrio un error');
            }




    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Compra  $compra
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $compra = new Compra();
        $detallecompra = new DetalleCompra();
        $proveedor = new Proveedor();
        $moneda = new Moneda();
        $producto = new Producto();
        $datosCompra = $compra->getById($id)->get()->first()->toArray();

        $proveedores = $proveedor->getById($compra->proveedor_id);
        $monedas = $moneda->getById($compra->moneda_id);


        $proveedores = $proveedor->getById($datosCompra["proveedor_id"]);
        $monedas = $moneda->getById($datosCompra["moneda_id"]);

        $datosDetalleCompra = $detallecompra->getByCompraId($id);

        foreach ($datosDetalleCompra as $detalle){
            $detalle->producto = $detalle->producto()->get()->first()->descripcion;

        }

        $data = [
            'compra' => $compra->getById($id),
            'proveedores' => $proveedores,
            'monedas' => $monedas,
            'detalleCompra' => $datosDetalleCompra->toArray()
        ];
        return view('compra.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Compra  $compra
     * @return \Illuminate\Http\Response
     */
    public function edit(Compra $compra)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCompraRequest  $request
     * @param  \App\Models\Compra  $compra
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCompraRequest $request, Compra $compra)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Compra  $compra
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Compra $compra)
    {
        $compra =  new Compra();

        try {
            $compra->eliminar($id);


            return [
                'success' => true,
            ];
        } catch (\Throwable $th) {

            return [
                'success' => false,
                'error' => 'Ocurrio un error al eliminar'
            ];
        }
    }
    public function get(Request $request)
    {
        $porPagina = $request->input('porPagina', env('ITEMS_POR_PARGINA'));
        $pagina = $request->input('pagina', 1);
        $buscar = $request->input('buscar', false);

        $compra = new Compra();

        $compras = $compra->getAll();

        if ($buscar) {
            $compras = $compra->getFiltered($buscar);
        }

        $comprasPaginados = $this->paginate($compras, env('ITEMS_POR_PARGINA'), $pagina);

        foreach ($comprasPaginados as $compra) {
            //$compra->producto = $compra->producto()->get()->first()->descripcion;
            $compra->proveedor = $compra->proveedor()->get()->first()->razon_social;
            $compra->moneda = $compra->moneda()->get()->first()->descripcion;
        }

        $comprasPaginados = $comprasPaginados->toArray();

        // Parche para que siempre devuelva un array de objetos
        if ($pagina > 1) {
            $arrayAuxiliar = $comprasPaginados["data"];
            $comprasPaginados["data"] = [];

            foreach ($arrayAuxiliar as $key => $value) {
                $comprasPaginados["data"][] = $value;
            }
        }

        return $comprasPaginados;
    }
}
