<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categoria = new Categoria();

        $categorias = $categoria->getAll();

        return view('categoria.index', ['datos' => $this->paginate($categorias, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje'=>'']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('categoria.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCategoriaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCategoriaRequest $request)
    {
        $categoria =  new Categoria();

        try {
            $datos = $request->all();

            unset($datos['_token']);

            $categoria->insertar($datos);

            $categorias = $categoria->getAll();

            return view('categoria.index', ['datos' => $this->paginate($categorias, env('ITEMS_POR_PARGINA'), 1)->toArray(), 'mensaje' => 'Categoria insertado correctamente']);
        } catch (\Throwable $th) {
            return redirect()->back()->with('message','Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $categoria = new Categoria();
        return view('categoria.show', ['categoria' => $categoria->getById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

     /*    $categoria = Categoria::find($id);
        return view('categoria.edit')->with('categoria',$categoria); */

        $categoria = new Categoria();
        return view('categoria.edit', ['categoria' => $categoria->getById($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCategoriaRequest  $request
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function update($id,UpdateCategoriaRequest $request)
    {

        try {
            $categoria =  new Categoria();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $result = $categoria->actualizar($id, $datos);

            return redirect()->route('categorias.index');
        } catch (\Throwable $th) {
            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Categoria $categoria)
    {
        $categoria =  new Categoria();

        try {
            $categoria->eliminar($id);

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

        $categoria = new Categoria();

        $categorias = $categoria->getAll();

        if ($buscar) {
            $categorias = $categoria->getFiltered($buscar);
        }

        $datosPaginados = $this->paginate($categorias, $porPagina, $pagina)->toArray();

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
