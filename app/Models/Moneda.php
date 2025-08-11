<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Moneda extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'descripcion'
    ];

    protected $guarded = [
        'id'
    ];

    public function getAll()
    {
        return Moneda::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Moneda::orWhere('descripcion', 'like', $mascara)->orWhere('simbolo', 'like', $mascara)->get();
    }


    public function getById($id)
    {
        return Moneda::find($id);
    }

    public function insertar($moneda)
    {
        return Moneda::insert($moneda);
    }

    public function actualizar($id, $moneda)
    {
        return Moneda::where('id', $id)->update($moneda);
    }

    public function eliminar($id)
    {
        return Moneda::where('id', $id)->delete();
    }
}
