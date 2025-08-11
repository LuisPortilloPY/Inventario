<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
use App\Models\Moneda;
use App\Models\Producto;

class Venta extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'fecha',
        'condicion',
        'cliente_id',
        'monto',
        'moneda_id',
        'estado',


    ];
    protected $guarded = [
        'id'
    ];
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    public function Producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function moneda()
    {
        return $this->belongsTo(Moneda::class);
    }


    public function getAll()
    {
        return Venta::where('estado', 'activo')->get();
    }
    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Venta::where('condicion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return Venta::find($p_id);
    }
    public function insertar($venta)
    {
        return Venta::insert($venta);
    }

    public function actualizar($id, $venta)
    {
        return Venta::where('id', $id)->update($venta);
    }

    public function eliminar($id)
    {
        return Venta::where('id', $id)->update(['estado' => 'anulado']);
    }

    public function InsertarObtenerId($venta)
    {
        return Venta::insertGetId($venta);
    }

    public function getEntreFechas($fecha_inicial, $fecha_final){
        return Venta::where("fecha",">=", $fecha_inicial)->where("fecha","<=", $fecha_final);
    }
}
