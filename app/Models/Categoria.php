<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SubCategoria;

class Categoria extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'descripcion',
    ];

    protected $guarded = [
        'id'
    ];

    // Relacion uno a muchos

    public function sub_categorias()
    {
        return $this->hasMany(SubCategoria::class);
    }

    public function getAll()
    {
        return Categoria::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Categoria::where('descripcion', 'like', $mascara)->get();
    }

    public function getById($id)
    {
        return Categoria::find($id);
    }

    public function insertar($categoria)
    {
        return Categoria::insert($categoria);
    }

    public function actualizar($id,$categoria)
    {
        return Categoria::where('id', $id)->update($categoria);
    }

    public function eliminar($p_id)
    {
        return Categoria::where('id', $p_id)->delete();
    }

}
