<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
   
    public $timestamps = false;

    protected $fillable = [
        'razon_social',
        'cedula',
        'ruc',
        'direccion',
        'telefono',
        'tipo',
    ];
    protected $guarded = [
        'id'
    ];
    public function getAll()
    {
        return Cliente::all();
    }

    public function getFiltered($p_buscar){
        $mascara = '%' . $p_buscar . '%';

        return Cliente::where(function ($q) use ($mascara) {
            $q->where('razon_social', 'like', $mascara)
                ->orWhere('cedula', 'like', $mascara)
                ->orWhere('ruc', 'like', $mascara)
                ->orWhere('telefono', 'like', $mascara);
        })->get();
    }

    public function getById($p_id)
    {
        return Cliente::find($p_id);
    }

    public function insertar($cliente)
    {
        return Cliente::insert($cliente);
    }
    
    public function actualizar($p_id,$cliente)
    {
        return Cliente::where('id', $p_id)->update($cliente);
    }

    public function eliminar($p_id)
    {
        return Cliente::where('id', $p_id)->delete();
    }
}
