<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Models\Cliente;
use App\Models\Moneda;
use App\Models\Producto;
use App\Models\Detalleventa;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $venta = new Venta();

        $ventas = $venta->getAll();

        $ventasPaginados = $this->paginate($ventas, env('ITEMS_POR_PARGINA'), 1);


        foreach ($ventasPaginados as $venta) {

            $venta->cliente = $venta->cliente()->get()->first()->razon_social;
            $venta->moneda = $venta->moneda()->get()->first()->descripcion;


        }

        return view('venta.index', ['datos' => $ventasPaginados->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $venta = new Venta();
        $cliente = new Cliente();
        $moneda = new Moneda();
        $producto = new Producto();

        $ventas = $venta->getAll();
        $clientes = $cliente->getAll();
        $monedas = $moneda->getAll();
        $productos = $producto->getAll();

        return view('venta.create', ['clientes' => $clientes, 'monedas' => $monedas, 'productos'=>$productos]);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreVentaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreVentaRequest $request)
    {
        $venta = new Venta();
        $producto = new Producto();
        $detalleVenta = new DetalleVenta();

        try {
            $data = $request->all();
            unset($data["_token"]);
            //Poner las cosas de compras en este array
            $ventaData =  [
                'cliente_id' => $data['cliente_id'],
                'fecha' => $this->getFechaHoraActual(),
                'condicion' => $data['condicion'],
                'moneda_id' => $data['moneda_id'],
                'estado' => 'activo',
                'monto' => $data['monto'],
            ];

            $venta_id = $venta->InsertarObtenerId($ventaData);

            $datosDetalleVenta = json_decode($data["detalleVenta"], true);

            foreach ($datosDetalleVenta as $detalle) {
                $cantidadActual = $producto->getById($detalle["producto_id"])->get()->first()->stock;

                $datosProductos = [
                    "stock" => $cantidadActual - $detalle["cantidad"]
                ];
                $producto->actualizar($detalle["producto_id"], $datosProductos);

                $detalle['venta_id'] = $venta_id;

                unset($detalle["producto"]);
                unset($detalle["sub_total"]);

                $detalleVenta->insertar($detalle);
            }

            return redirect()->route('ventas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $venta = new Venta();
        $detalleventa = new Detalleventa();
        $cliente = new Cliente();
        $moneda = new Moneda();
        $producto = new Producto();
        $datosventa = $venta->getById($id)->get()->first()->toArray();

        $clientes = $cliente->getById($datosventa["cliente_id"]);
        $monedas = $moneda->getById($datosventa["moneda_id"]);




        $datosDetalleventa = $detalleventa->getByventaId($id)->get();

        foreach ($datosDetalleventa as $detalle) {
            $detalle->producto = $detalle->producto()->get()->first()->descripcion;
        }


        $data = [
            'venta' => $venta->getById($id),
            'clientes' => $clientes,
            'monedas' => $monedas,

            'detalleventa' =>  $datosDetalleventa->toArray()

        ];

        return view('venta.show',$data);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $venta = new Venta();
        $cliente = new Cliente();
        $moneda = new Moneda();


        $clientes = $cliente->getAll();
        $monedas = $moneda->getAll();

        $data = [
            'venta' => $venta->getById($id),
            'clientes' => $clientes,
            'monedas' => $monedas,
        ];
        return view('venta.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateVentaRequest  $request
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateVentaRequest $request)
    {
        try {
            $venta =  new Venta();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $venta->actualizar($id, $datos);


            return redirect()->route('ventas.index');
        } catch (\Throwable $th) {


            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Venta $venta)
    {
        $venta =  new Venta();

        try {
            $venta->eliminar($id);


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

        $venta = new Venta();

        $ventas = $venta->getAll();

        if ($buscar) {
            $ventas = $venta->getFiltered($buscar);
        }

        $ventasPaginados = $this->paginate($ventas, env('ITEMS_POR_PARGINA'), $pagina);

        foreach ($ventasPaginados as $venta) {
            $venta->cliente = $venta->cliente()->get()->first()->razon_social;
            $venta->moneda = $venta->moneda()->get()->first()->descripcion;

        }

        $ventasPaginados = $ventasPaginados->toArray();

        // Parche para que siempre devuelva un array de objetos
        if ($pagina > 1) {
            $arrayAuxiliar = $ventasPaginados["data"];
            $ventasPaginados["data"] = [];

            foreach ($arrayAuxiliar as $key => $value) {
                $ventasPaginados["data"][] = $value;
            }
        }

        return $ventasPaginados;
}
}
