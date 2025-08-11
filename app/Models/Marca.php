<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Marca extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'descripcion'
    ];

    protected $guarded = [
        'id'
    ];

public function marcas()
{
    return $this->hasMany(Marca::class);
}

public function getAll()
{
    return Marca::all();
}

public function getFiltered($p_buscar)
{
    $mascara = '%' . $p_buscar . '%';

    return Marca::where('descripcion', 'like', $mascara)->get();
}


public function getById($id)
{
    return Marca::find($id);
}

public function insertar($marca)
{
    return Marca::insert($marca);
}

public function actualizar($id,$marca)
{
    return Marca::where('id', $id)->update($marca);
}

public function eliminar($id)
{
    return Marca::where('id', $id)->delete();
}
}
