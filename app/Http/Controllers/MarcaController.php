<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Http\Requests\StoreMarcaRequest;
use App\Http\Requests\UpdateMarcaRequest;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $marca = new Marca();

        $marcas = $marca->getAll();

        return view('marca.index', ['datos' => $this->paginate($marcas, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje'=>'']);
        //$marcas = Marca::all();
        //return view('marca.index')->with('marcas',$marcas);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('marca.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMarcaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMarcaRequest $request)
    {
        //
        $marca =  new Marca();

        try {
            $datos = $request->all();

            unset($datos['_token']);

            $marca->insertar($datos);

            $marcas = $marca->getAll();

            return redirect()->route('marcas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message','Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Marca  $marca
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
       $marca = new Marca();
       return view('marca.show', ['marca' => $marca->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Marca  $marca
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $marca = new Marca();

        return view('marca.edit', ['marca' => $marca->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMarcaRequest  $request
     * @param  \App\Models\Marca  $marca
     * @return \Illuminate\Http\Response
     */
    public function update($id,UpdateMarcaRequest $request)
    {
        //
        try {
            $marca =  new Marca();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $marca->actualizar($id, $datos);

            return redirect()->route('marcas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Marca  $marca
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Marca $marca)
    {
        //
        $marca =  new Marca();

        try {
            $marca->eliminar($id);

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

        $marca = new Marca();

        $marcas = $marca->getAll();

        if ($buscar) {
            $marcas = $marca->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($marcas, $porPagina, $pagina)->toArray();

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
