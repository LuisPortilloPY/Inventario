<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'descripcion',
    ];

    protected $guarded = [
        'id'
    ];

    public function getAll()
    {
        return Caja::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Caja::where('descripcion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return Caja::find($p_id);
    }

    public function insertar($caja)
    {
        return Caja::insert($caja);
    }

    public function actualizar($p_id,$caja)
    {
        return Caja::where('id', $p_id)->update($caja);
    }

    public function eliminar($p_id)
    {
        return Caja::where('id', $p_id)->delete();
    }

}
