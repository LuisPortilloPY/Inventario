<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Http\Requests\StoreCajaRequest;
use App\Http\Requests\UpdateCajaRequest;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $caja = new Caja();
        
        $cajas = $caja->getAll();
        return view('caja.index', ['datos' => $this->paginate($cajas,env("ITEMS_POR_PARGINA") , 1)->toArray(), 'mensaje'=>'']);
    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('caja.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCajaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCajaRequest $request)
    {
        $caja =  new Caja();
        try {
            $data=$request->ALL();
            unset ($data["_token"]);
            $caja->insertar($data);
            $cajas = $caja->getAll();
            return redirect()->route('cajas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message','Ocurrio un error');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Caja  $caja
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $caja = new Caja();
        return view('caja.show', ['caja' => $caja->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Caja  $caja
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $caja = new caja();  
        return view('caja.edit', ['caja' => $caja->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCajaRequest  $request
     * @param  \App\Models\Caja  $caja
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdatecajaRequest $request)    
    {
        try {
            $caja =  new Caja();
            $datos = $request->all();
            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);
            $result = $caja->actualizar($id, $datos);       
            return redirect()->route('cajas.index');           
        } catch (\Throwable $th) {           
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Caja  $caja
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Caja $caja)
    {
        $caja =  new Caja();
        try {
            $caja->eliminar($id);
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

        $caja = new Caja();

        $cajas = $caja->getAll();

        if ($buscar) {
            $cajas = $caja->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($cajas, $porPagina, $pagina)->toArray();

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
