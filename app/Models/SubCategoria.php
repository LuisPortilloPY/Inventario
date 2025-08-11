<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class SubCategoria extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'categoria_id'
    ];
    protected $guarded = [
        'id'
    ];

    //Relacion uno a muchos inverso
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function getAll(){
        return SubCategoria::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return SubCategoria::where('descripcion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return SubCategoria::find($p_id);
    }
    public function insertar($SubCategoria)
    {
        return SubCategoria::insert($SubCategoria);
    }

    public function actualizar($p_id,$SubCategoria)
    {
        return SubCategoria::where('id', $p_id)->update($SubCategoria);
    }

    public function eliminar($p_id)
    {
        return SubCategoria::where('id', $p_id)->delete();
    }
}
