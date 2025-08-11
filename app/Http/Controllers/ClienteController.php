<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Http\Request;
/**
 * @todo  agregar listado de deudas por cliente y que eso se pueda imprimir despues
 */
class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cliente = new Cliente();

        $clientes = $cliente->getAll();

        return view('cliente.index', ['datos' => $this->paginate($clientes, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje'=>'']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cliente.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreClienteRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreClienteRequest $request)
    {
        $cliente =  new Cliente();

        try {
            $data=$request->all();
            unset ($data["_token"]);

            $cliente->insertar ($data);



            return redirect()->route('clientes.index');

        } catch

         (\Throwable $th) {

                     return redirect()->back()->with('message','Ocurrio un error');

        }
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $cliente = new Cliente();
        return view('cliente.show', ['cliente' => $cliente->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cliente = new Cliente();

        return view('cliente.edit', ['cliente' => $cliente->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  integer  $id
     * @param  \App\Http\Requests\UpdateClienteRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateClienteRequest $request)
    {
        try {
            $cliente =  new Cliente();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $cliente->actualizar($id, $datos);


            return redirect()->route('clientes.index');
        } catch (\Throwable $th) {


            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Cliente $cliente)
    {
        $cliente =  new Cliente();

        try {
            $cliente->eliminar($id);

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

        $cliente = new Cliente();

        $clientes = $cliente->getAll();

        if ($buscar) {
            $clientes = $cliente->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($clientes, $porPagina, $pagina)->toArray();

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
