<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Proveedor;
use App\Models\Moneda;
use App\Models\Producto;

class Compra extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
       
        'proveedor_id',
        'moneda_id',
        'fecha',
        'condicion',
    ];

    protected $guarded = [
        'id'
    ];
    public function Producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function moneda()
    {
        return $this->belongsTo(Moneda::class);
    }

    public function getAll(){
        return Compra::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Compra::Where('condicion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return Compra::find($p_id);
    }
    public function insertar($Compra)
    {
        return Compra::insert($Compra);
    }

    public function eliminar($id)
    {
        return Compra::where('id', $id)->update(['estado' => 'anulado']);
    }
    public function InsertarObtenerId($compra)
    {
        return Compra::insertGetId($compra);
    }
}