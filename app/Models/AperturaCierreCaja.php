<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AperturaCierreCaja extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'monto_incial',
        'monto_final',
        'fecha_apertura',
        'fecha_cierre',
        'caja_id',
       

    ];
    protected $guarded = [
        'id'
    ];
    public function caja()
    {
        return $this->belongsTo(caja::class);
    }

    public function getAll()
    {
        return AperturaCierreCaja::where("estado","activo")->get();
    }
    public function getFiltered($p_buscar)
    {
        $mascara = '%' . $p_buscar . '%';

        return AperturaCierreCaja::where('fecha_apertura', 'like', $mascara)->get();
    }

    public function getById($p_id)
    {
        return AperturaCierreCaja::find($p_id);
    }
    public function insertar($AperturaCierreCaja)
    {
        return AperturaCierreCaja::insert($AperturaCierreCaja);
    }

    public function actualizar($id, $AperturaCierreCaja)
    {
        return AperturaCierreCaja::where('id', $id)->update($AperturaCierreCaja);
    }

    public function anular ($id)
    {
        return AperturaCierreCaja::where('id', $id)->update(['estado' => 'anulado']);
    }
}
