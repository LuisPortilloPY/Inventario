<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detalleventa extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'cantidad',
        'precio_venta',
        'venta_id',
        'producto_id',


    ];
    protected $guarded = [
        'id'
    ];
    public function venta()
    {
        return $this->belongsTo(venta::class);
    }

    public function producto()
    {
        return $this->belongsTo(producto::class);
    }


    public function getAll()
    {
        return Detalleventa::all();
    }
    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Detalleventa::where('descripcion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return Detalleventa::find($p_id);
    }
    public function insertar($detalle)
    {
        return Detalleventa::insert($detalle);
    }

    public function actualizar($id, $detalle)
    {
        return Detalleventa::where('id', $id)->update($detalle);
    }

    public function eliminar($id)
    {
        return Detalleventa::where('id', $id)->delete();
    }
    public function getByVentaId($p_venta_id){
        return Detalleventa::where('venta_id', $p_venta_id);
}
}