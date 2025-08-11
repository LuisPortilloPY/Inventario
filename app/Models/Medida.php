<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medida extends Model
{
    use HasFactory;
   
    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'simbolo',
        
    ];
    protected $guarded = [
        'id'
    ];
    public function getAll()
    {
        return Medida::all();
    }

    public function getFiltered($p_buscar){
        $mascara = '%' . $p_buscar . '%';

        return Medida::where(function ($q) use ($mascara) {
            $q->where('descripcion', 'like', $mascara)
                
                ->orWhere('simbolo', 'like', $mascara);
        })->get();
    }

    public function getById($p_id)
    {
        return Medida::find($p_id);
    }

    public function insertar($medida)
    {
        return Medida::insert($medida);
    }
    
    public function actualizar($p_id,$medida)
    {
        return Medida::where('id', $p_id)->update($medida);
    }

    public function eliminar($p_id)
    {
        return Medida::where('id', $p_id)->delete();
    }
}
