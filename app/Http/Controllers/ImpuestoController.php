<?php

namespace App\Http\Controllers;

use App\Models\Impuesto;
use App\Http\Requests\StoreImpuestoRequest;
use App\Http\Requests\UpdateImpuestoRequest;
use Illuminate\Http\Request;

class ImpuestoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $impuesto = new Impuesto();

        $impuestos = $impuesto->getAll();

        return view('impuesto.index', ['datos' => $this->paginate($impuestos, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje'=>'']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('impuesto.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreImpuestoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreImpuestoRequest $request)
    {
        $impuesto =  new Impuesto();

        try {
            $data=$request->ALL();
            unset ($data["_token"]);
            $impuesto->insertar($data);

            $impuestos = $impuesto->getAll();

            return redirect()->route('impuestos.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message','Ocurrio un error');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Impuesto  $impuesto
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $impuesto = new Impuesto();
        return view('impuesto.show', ['impuesto' => $impuesto->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Impuesto  $impuesto
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $impuesto = new Impuesto();
        
        return view('impuesto.edit', ['impuesto' => $impuesto->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  integer  $id
     * @param  \App\Http\Requests\UpdateMedidaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateImpuestoRequest $request)    
    {
        try {
            $impuesto =  new Impuesto();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $impuesto->actualizar($id, $datos);
            
           
            return redirect()->route('impuestos.index');
            
            
        } catch (\Throwable $th) {
           
            
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Impuesto  $impuesto
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Impuesto $impuesto)
    {
        $impuesto =  new Impuesto();

        try {
            $impuesto->eliminar($id);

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

        $impuesto = new Impuesto();

        $impuestos = $impuesto->getAll();

        if ($buscar) {
            $impuestos = $impuesto->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($impuestos, $porPagina, $pagina)->toArray();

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
