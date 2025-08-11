<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMonedaRequest;
use App\Http\Requests\UpdateMonedaRequest;
use App\Models\Moneda;
use Illuminate\Http\Request;

class MonedaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $moneda = new Moneda();

        $monedas = $moneda->getAll();

        return view('moneda.index', ['datos' => $this->paginate($monedas, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('moneda.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMonedaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMonedaRequest $request)
    {
        //
        $moneda =  new Moneda();

        try {
            $datos = $request->all();

            unset($datos['_token']);

            $moneda->insertar($datos);

            $monedas = $moneda->getAll();

            return redirect()->route('monedas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ Moneda   $moneda
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $moneda = new Moneda();

        return view('moneda.show', ['moneda' => $moneda->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ Moneda   $moneda
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $moneda = new Moneda();

        return view('moneda.edit', ['moneda' => $moneda->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMonedaRequest  $request
     * @param  \App\Models\ Moneda   $moneda
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateMonedaRequest $request)
    {
        try {
            $moneda =  new Moneda();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $moneda->actualizar($id, $datos);

            return redirect()->route('monedas.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ Moneda   $moneda
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Moneda $moneda)
    {
        //
        $moneda =  new Moneda();

        try {
            $moneda->eliminar($id);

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

        $moneda = new Moneda();

        $monedas = $moneda->getAll();

        if ($buscar) {
            $monedas = $moneda->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($monedas, $porPagina, $pagina)->toArray();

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
