<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\SubCategoria;
use App\Models\Marca;
use App\Models\Impuesto;
use App\Models\Medida;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $producto = new Producto();

        $productos = $producto->getAll();

        $productosPaginados = $this->paginate($productos, env('ITEMS_POR_PARGINA'), 1);


        foreach ($productosPaginados as $producto) {
            $producto->impuesto = $producto->impuesto()->get()->first()->descripcion;
            $producto->marca = !is_null($producto->marca()->get()->first()) ? $producto->marca()->get()->first()->descripcion : "";
            $producto->subcategoria = !is_null($producto->subcategoria()->get()->first()) ? $producto->subcategoria()->get()->first()->descripcion : "";
            $producto->medida = !is_null($producto->medida()->get()->first()) ? $producto->medida()->get()->first()->descripcion : "";
        }

        return view('producto.index', ['datos' => $productosPaginados->toArray(), 'mensaje' => '']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $producto = new Producto();
        $impuesto = new Impuesto();
        $marca = new Marca();
        $subCategoria = new SubCategoria();
        $medida = new Medida();

        $productos = $producto->getAll();
        $impuestos = $impuesto->getAll();
        $marcas = $marca->getAll();
        $subCategorias = $subCategoria->getAll();
        $medidas = $medida->getAll();

        return view('producto.create', ['impuestos' => $impuestos, 'marcas' => $marcas, 'subcategorias' => $subCategorias, 'medidas' => $medidas]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProductoRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProductoRequest $request)
    {
        $producto =  new Producto();

        try {
            $data = $request->all();
            unset($data["_token"]);

            $producto->insertar($data);

            return redirect()->route('productos.index');
        } catch (\Throwable $th) {

            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $producto = new Producto();
        $impuesto = new Impuesto();
        $marca = new Marca();
        $subCategoria = new SubCategoria();
        $medida = new Medida();

        $impuestos = $impuesto->getAll();
        $marcas = $marca->getAll();
        $subCategorias = $subCategoria->getAll();
        $medidas = $medida->getAll();

        $data = [
            'producto' => $producto->getById($id),
            'impuestos' => $impuestos,
            'marcas' => $marcas,
            'subcategorias' => $subCategorias,
            'medidas' => $medidas
        ];
        return view('producto.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $producto = new Producto();
        $impuesto = new Impuesto();
        $marca = new Marca();
        $subCategoria = new SubCategoria();
        $medida = new Medida();

        $impuestos = $impuesto->getAll();
        $marcas = $marca->getAll();
        $subCategorias = $subCategoria->getAll();
        $medidas = $medida->getAll();

        $data = [
            'producto' => $producto->getById($id),
            'impuestos' => $impuestos,
            'marcas' => $marcas,
            'subcategorias' => $subCategorias,
            'medidas' => $medidas
        ];
        return view('producto.edit', $data);
    }

    public function showApi($id)
    {
        $producto = new Producto();
        $impuesto = new Impuesto();
        $marca = new Marca();
        $subCategoria = new SubCategoria();
        $medida = new Medida();
        $impuestos = $impuesto->getAll();
        $marcas = $marca->getAll();
        $subCategorias = $subCategoria->getAll();
        $medidas = $medida->getAll();

        $data = [
            'producto' => $producto->getById($id),
            'impuestos' => $impuestos,
            'marcas' => $marcas,
            'subcategorias' => $subCategorias,
            'medidas' => $medidas
        ];
        return $data;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProductoRequest  $request
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function update($id, UpdateProductoRequest $request)
    {
        try {
            $producto =  new Producto();

            $datos = $request->all();

            unset($datos['id']);
            unset($datos['_token']);
            unset($datos['_method']);

            $producto->actualizar($id, $datos);


            return redirect()->route('productos.index');
        } catch (\Throwable $th) {

            return redirect()->back()->with('message', 'Ocurrio un error');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Producto $producto)
    {
        $producto =  new Producto();

        try {
            $producto->eliminar($id);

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

        $producto = new Producto();

        $productos = $producto->getAll();

        if ($buscar) {
            $productos = $producto->getFiltered($buscar);
        }

        $productosPaginados = $this->paginate($productos, env('ITEMS_POR_PARGINA'), $pagina);

        foreach ($productosPaginados as $producto) {
            $producto->impuesto = $producto->impuesto()->get()->first()->descripcion;
            $producto->marca = !is_null($producto->marca()->get()->first()) ? $producto->marca()->get()->first()->descripcion : "";
            $producto->subcategoria = !is_null($producto->subcategoria()->get()->first()) ? $producto->subcategoria()->get()->first()->descripcion : "";
            $producto->medida = !is_null($producto->medida()->get()->first()) ? $producto->medida()->get()->first()->descripcion : "";
        }

        $productosPaginados = $productosPaginados->toArray();

        // Parche para que siempre devuelva un array de objetos
        if ($pagina > 1) {
            $arrayAuxiliar = $productosPaginados["data"];
            $productosPaginados["data"] = [];

            foreach ($arrayAuxiliar as $key => $value) {
                $productosPaginados["data"][] = $value;
            }
        }

        return $productosPaginados;
    }
}
