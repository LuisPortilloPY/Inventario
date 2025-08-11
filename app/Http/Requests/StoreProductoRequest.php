<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class StoreProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'descripcion' => [
                'required',
                'string',
                'min: 1',
                'max: 255',
            ],
            "codigo_barra" => [
                'max:50',
                'required',
                'string',
            ],
            "stock" => [
                'required',
                'numeric',
            ],
            "stock_minimo" => [
                'required',
                'numeric',
            ],
            "fecha_vencimiento" => [
                'nullable',
                'date',
            ],
            "precio_compra" => [
                'required',
                'numeric',
            ],
            "precio_venta" => [
                'required',
                'numeric',
            ],
            "impuesto_id" => [
                'required',
                'integer',
            ],
            "marca_id" => [
                'nullable',
                'integer',
            ],
            "subcategoria_id" => [
                'nullable',
                'integer',
            ],
            "medida_id" => [
                'nullable',
                'integer',
            ]
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        return redirect()->back()->withErrors($validator->errors()->messages());
    }
}
