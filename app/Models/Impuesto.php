<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Impuesto extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'porcentaje'
    ];

    protected $guarded = [
        'id'
    ];

    // Relacion uno a muchos

    public function personas()
    {
        return $this->hasMany(Persona::class);
    }
    // fin relacion uno a muchos

    public function getAll()
    {
        return Impuesto::all();
    }

    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return Impuesto::where('descripcion', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return Impuesto::find($p_id);
    }

    public function insertar($Impuesto)
    {
        return Impuesto::insert($Impuesto);
    }

    public function actualizar($p_id,$Impuesto)
    {
        return Impuesto::where('id', $p_id)->update($Impuesto);
    }

    public function eliminar($p_id)
    {
        return Impuesto::where('id', $p_id)->delete();
    }

}
