<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Producto;


class DetalleCompra extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        
        'producto_id',
        'cantidad',
        'precio_compra',
        'precio_venta',
        
        
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function getAll()
    {
        return DetalleCompra::all();
    }
    


    public function getById($compra_id)
    {
        return DetalleCompra::find($compra_id);
        
    }
    public function insertar($detalleCompra)
    {
        return DetalleCompra::insert($detalleCompra);
    }

    public function getByCompraId($p_compra_id){
        return DetalleCompra::where('compra_id', $p_compra_id)->get();
    }

}