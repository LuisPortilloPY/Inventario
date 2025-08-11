<?php

namespace App\Http\Controllers;

use App\Models\Medida;
use App\Http\Requests\StoreMedidaRequest;
use App\Http\Requests\UpdateMedidaRequest;
use Illuminate\Http\Request;

class MedidaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $medida = new Medida();

        $medidas = $medida->getAll();

        return view('medida.index', ['datos' => $this->paginate($medidas, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje'=>'']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('medida.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMedidaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMedidaRequest $request)
    {
        $medida =  new Medida();

        try {
            $data=$request->all();
            unset ($data["_token"]);
            
            $medida->insertar ($data);

          
               
            return redirect()->route('medidas.index');
            
        } catch
        
         (\Throwable $th) {
           
                     return redirect()->back()->with('message','Ocurrio un error');
            
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Medida  $medida
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $medida = new Medida();
        return view('medida.show', ['medida' => $medida->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Medida  $medida
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $medida = new Medida();
        
        return view('medida.edit', ['medida' => $medida->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  integer  $id
     * @param  \App\Http\Requests\UpdateMedidaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateMedidaRequest $request)    
    {
        try {
            $medida =  new Medida();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $medida->actualizar($id, $datos);
            
           
            return redirect()->route('medidas.index');
        } catch (\Throwable $th) {
     
            
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Medida  $medida
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Medida $medida)
    {
        $medida =  new Medida();

        try {
            $medida->eliminar($id);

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

        $medida = new Medida();

        $medidas = $medida->getAll();

        if ($buscar) {
            $medidas = $medida->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($medidas, $porPagina, $pagina)->toArray();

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
