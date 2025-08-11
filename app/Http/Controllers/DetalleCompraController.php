<?php

namespace App\Http\Controllers;

use App\Models\DetalleCompra;
use App\Http\Requests\StoreDetalleCompraRequest;
use App\Http\Requests\UpdateDetalleCompraRequest;
use App\Models\Producto;

class DetalleCompraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $detallecompra = new DetalleCompra();
    
        $detallecompras = $detallecompra->getAll();
      
        

        $detallecomprasPaginados = $this->paginate($detallecompras, env('ITEMS_POR_PARGINA'), 1);


        foreach ($detallecomprasPaginados as $detallecompra) {

            $detallecompra->producto = $detallecompra->producto()->get()->first()->descripcion;
           
            
        }

        return view('compra.index', ['datos' => $detallecomprasPaginados->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $detallecompra = new DetalleCompra();
        $producto = new Producto();
       
        $detallecompras = $detallecompra->getAll();
        $productos = $producto->getAll();
        
       

        return view('compra.create', ['productos' => $productos]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDetalleCompraRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetalleCompraRequest $request)
    {
        $detallecompra =  new DetalleCompra();

        try {
            $data = $request->all();
            unset($data["_token"]);

            $detallecompra->insertar($data);

            return redirect()->route('compra.create');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DetalleCompra  $detalleCompra
     * @return \Illuminate\Http\Response
     */
    public function show(DetalleCompra $detalleCompra)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DetalleCompra  $detalleCompra
     * @return \Illuminate\Http\Response
     */
    public function edit(DetalleCompra $detalleCompra)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDetalleCompraRequest  $request
     * @param  \App\Models\DetalleCompra  $detalleCompra
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetalleCompraRequest $request, DetalleCompra $detalleCompra)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DetalleCompra  $detalleCompra
     * @return \Illuminate\Http\Response
     */
    public function destroy(DetalleCompra $detalleCompra)
    {
        //
    }
}
