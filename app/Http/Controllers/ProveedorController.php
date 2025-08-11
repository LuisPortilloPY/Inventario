<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Http\Requests\StoreProveedorRequest;
use App\Http\Requests\UpdateProveedorRequest;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $proveedor = new Proveedor();

        $proveedors = $proveedor->getAll();

        return view('proveedor.index', ['datos' => $this->paginate($proveedors, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('proveedor.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProveedorRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProveedorRequest $request)
    {
        $proveedor =  new Proveedor();

        try {
            $data = $request->all();
            unset($data["_token"]);

            $proveedor->insertar($data);

            return redirect()->route('proveedors.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $proveedor = new Proveedor();
        return view('proveedor.show', ['proveedor' => $proveedor->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $proveedor = new Proveedor();

        return view('proveedor.edit', ['proveedor' => $proveedor->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  integer  $id
     * @param  \App\Http\Requests\UpdateproveedorRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateproveedorRequest $request)
    {
        try {
            $proveedor =  new Proveedor();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $proveedor->actualizar($id, $datos);


            return redirect()->route('proveedors.index');
        } catch (\Throwable $th) {


            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Proveedor $proveedor)
    {
        $proveedor =  new Proveedor();

        try {
            $proveedor->eliminar($id);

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

        $proveedor = new Proveedor();

        $proveedors = $proveedor->getAll();

        if ($buscar) {
            $proveedors = $proveedor->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($proveedors, $porPagina, $pagina)->toArray();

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
