<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SubCategoria;
use App\Models\Marca;
use App\Models\Impuesto;
use App\Models\Medida;

class Producto extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'codigo_barra',
        'stock',
        'stock_minimo',
        'fecha_vencimiento',
        'precio_compra',
        'precio_venta',
        'estado',
        'impuesto_id',
        'marca_id',
        'subcategoria_id',
        'medida_id',

    ];
    protected $guarded = [
        'id'
    ];
    public function impuesto()
    {
        return $this->belongsTo(impuesto::class);
    }

    public function marca()
    {
        return $this->belongsTo(marca::class);
    }

    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class);
    }
    public function medida()
    {
        return $this->belongsTo(medida::class);
    }

    public function getAll()
    {
        return Producto::where('estado', 'activo')->get();
    }
    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Producto::where(function ($q) use ($mascara) {
                $q->orWhere('descripcion', 'like', $mascara)
                    ->orWhere('codigo_barra', 'like', $mascara)
                    ->orWhere('fecha_vencimiento', 'like', $mascara);
            })->get();
    }

    public function getById($p_id)
    {
        return Producto::find($p_id);
    }
    public function insertar($producto)
    {
        return Producto::insert($producto);
    }

    public function actualizar($id, $producto)
    {
        return Producto::where('id', $id)->update($producto);

    }

    public function eliminar($id)
    {
        return Producto::where('id', $id)->update(['estado' => 'eliminado']);
    }

}
