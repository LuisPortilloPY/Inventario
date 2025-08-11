<?php

namespace App\Http\Controllers;

use App\Models\AperturaCierreCaja;
use App\Models\Caja;
use App\Models\User;
use App\Http\Requests\StoreAperturaCierreCajaRequest;
use App\Http\Requests\UpdateAperturaCierreCajaRequest;
use App\Models\Venta;
use Illuminate\Http\Request;

class AperturaCierreCajaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aperturacierre = new AperturaCierreCaja();

        $datosap = $aperturacierre->getAll();

        $datosPaginados = $this->paginate($datosap, env('ITEMS_POR_PARGINA'), 1);


        foreach ($datosPaginados as $dato) {
            $dato->caja = $dato->caja()->get()->first()->descripcion;
            
        }

        return view('apertura_cierre_cajas.index', ['datos' => $datosPaginados->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $usuario = new User();
        $caja = new Caja();

        return view("apertura_cierre_cajas.create",['usuarios' => $usuario->getAll()->get(), 'cajas' => $caja->getAll()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAperturaCierreCajaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAperturaCierreCajaRequest $request)
    {
        $aperturaCierreCaja = new AperturaCierreCaja();
        try {
            $data = $request->all();
            unset($data["_token"]);
            $data["fecha_apertura"]=$this->getFechaHoraActual();
            $aperturaCierreCaja->insertar($data);

            return $this->index();
        } catch (\Throwable $th) {
            return redirect()->back()->with('message','Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AperturaCierreCaja  $aperturaCierreCaja
     * @return \Illuminate\Http\Response
     */
    public function show(AperturaCierreCaja $aperturaCierreCaja)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AperturaCierreCaja  $aperturaCierreCaja
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $aperturaCierreCaja = new AperturaCierreCaja();
        $venta = new Venta();

        $aperturaCierreCajaData = $aperturaCierreCaja->getById($id);
        
        try {
            $montoFinal = $venta->getEntreFechas($aperturaCierreCajaData->fecha_apertura, $this->getFechaHoraActual())->sum("monto");
            
            $data = [
                "fecha_cierre" =>$this->getFechaHoraActual(),
                "monto_final" => $montoFinal
            ];
            
            $aperturaCierreCaja->actualizar($id, $data);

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

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAperturaCierreCajaRequest  $request
     * @param  \App\Models\AperturaCierreCaja  $aperturaCierreCaja
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAperturaCierreCajaRequest $request, AperturaCierreCaja $aperturaCierreCaja)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AperturaCierreCaja  $aperturaCierreCaja
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, AperturaCierreCaja $aperturaCierreCaja)
    {
        try {
            $aperturaCierreCaja->eliminar($id);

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

    public function get(Request $request){
        $porPagina = $request->input('porPagina', env('ITEMS_POR_PARGINA'));
        $pagina = $request->input('pagina', 1);
        $buscar = $request->input('buscar', false);

        $aperturaCierreCaja = new AperturaCierreCaja();

        $aperturaCierreCajas = $aperturaCierreCaja->getAll();

        if ($buscar) {
            $aperturaCierreCajas = $aperturaCierreCaja->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($aperturaCierreCajas, $porPagina, $pagina);

        foreach ($datosPaginados as $dato) {
            $dato->caja = $dato->caja()->get()->first()->descripcion;            
        }

        $datosPaginados = $datosPaginados->toArray();
        // Parche para que siempre devuelva un array de objetos
        if ($pagina > 1) {
            $arrayAuxiliar = $datosPaginados["data"];
            $datosPaginados["data"] = [];

            foreach ($arrayAuxiliar as $key => $value) {
                $datosPaginados["data"][] = $value;
            }
        }

        return $datosPaginados;
    }
}
