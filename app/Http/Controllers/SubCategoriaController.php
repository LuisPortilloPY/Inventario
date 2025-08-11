<?php

namespace App\Http\Controllers;

use App\Models\SubCategoria;
use App\Models\Categoria;
use App\Http\Requests\StoreSubCategoriaRequest;
use App\Http\Requests\UpdateSubCategoriaRequest;
use Illuminate\Http\Request;

class SubCategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subCategoria = new SubCategoria();

        $subCategorias = $subCategoria->getAll();

        $subCategoriasPaginados = $this->paginate($subCategorias, env('ITEMS_POR_PARGINA'), 1);

        foreach ($subCategoriasPaginados as $subCategoria) {
            $subCategoria->categoria = $subCategoria->categoria()->get()->first()->descripcion;
        }

        return view('subcategoria.index', ['datos' => $subCategoriasPaginados->toArray(), 'mensaje'=>'']);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categoria = new Categoria();

        $categorias = $categoria->getAll();

        return view('subcategoria.create',['categorias'=>$categorias]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSubCategoriaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSubCategoriaRequest $request)
    {
        $subCategoria =  new SubCategoria();

        try {
            $data=$request->all();
            unset ($data["_token"]);

            $subCategoria->insertar ($data);



            return redirect()->route('subcategorias.index');

        } catch

         (\Throwable $th) {

                     return redirect()->back()->with('message','Ocurrio un error');

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubCategoria  $subCategoria
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $subCategoria = new SubCategoria();

        $subCategoriaDatos = $subCategoria->getById($id);

        $categoria = $subCategoriaDatos->categoria()->get()->first();

        return view('subcategoria.show', ['subcategoria' => $subCategoriaDatos, 'categoria' => $categoria]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SubCategoria  $subCategoria
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $subCategoria = new SubCategoria();
        $categoria = new Categoria();

        $categorias = $categoria->getAll();

        return view('subcategoria.edit', ['subcategoria' => $subCategoria->getById($id), 'categorias' => $categorias]);
    }

  /**
     * Update the specified resource in storage.
     *
     * @param  integer  $id
     * @param  \App\Http\Requests\UpdateSubCategoriaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateSubCategoriaRequest $request)
    {
        try {
            $subCategoria =  new SubCategoria();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $subCategoria->actualizar($id, $datos);


            return redirect()->route('subcategorias.index');
        } catch (\Throwable $th) {


            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubCategoria  $subCategoria
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Subcategoria $subCategoria)
    {
        $subCategoria =  new SubCategoria();

        try {
            $subCategoria->eliminar($id);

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

        $subCategoria = new SubCategoria();

        $subCategorias = $subCategoria->getAll();

        if ($buscar) {
            $subCategorias = $subCategoria->getFiltered($buscar);
        }

        $subCategoriasPaginados = $this->paginate($subCategorias, env('ITEMS_POR_PARGINA'), $pagina);

        foreach ($subCategoriasPaginados as $subCategoria) {
            $subCategoria->categoria = $subCategoria->categoria()->get()->first()->descripcion;
        }

        $subCategoriasPaginados= $subCategoriasPaginados->toArray();

        // Parche para que siempre devuelva un array de objetos
        if ($pagina > 1) {
            $arrayAuxiliar = $subCategoriasPaginados["data"];
            $subCategoriasPaginados["data"] = [];

            foreach ($arrayAuxiliar as $key => $value) {
                $subCategoriasPaginados["data"][] = $value;
            }
        }

        return $subCategoriasPaginados;
    }
}
