<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'razon_social',
        'cedula',
        'ruc',
        'direccion',
        'telefono',
        'correo',
        'tipo',
    ];
    protected $guarded = [
        'id'
    ];
    public function getAll()
    {
        return Proveedor::all();
    }

    public function getFiltered($p_buscar){
        $mascara = '%' . $p_buscar . '%';

        return Proveedor::where(function ($q) use ($mascara) {
            $q->where('razon_social', 'like', $mascara)
                ->orWhere('cedula', 'like', $mascara)
                ->orWhere('ruc', 'like', $mascara)
                ->orWhere('telefono', 'like', $mascara);
        })->get();
    }

    public function getById($p_id)
    {
        return Proveedor::find($p_id);
    }

    public function insertar($proveedor)
    {
        return Proveedor::insert($proveedor);
    }

    public function actualizar($p_id,$proveedor)
    {
        return Proveedor::where('id', $p_id)->update($proveedor);
    }

    public function eliminar($p_id)
    {
        return Proveedor::where('id', $p_id)->delete();
    }
}
