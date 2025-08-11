<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreDetalleCompraRequest extends FormRequest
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

            "producto_id" => [
                'required',
                'integer',
            ],
            "cantidad" => [
                'required',
                'numeric',
            ],
            "precio_compra" => [
                'required',
                'numeric',
            ],
            "precio_venta" => [
                'required',
                'numeric',
            ]
    ];
}
protected function failedValidation(Validator $validator)
{
    return redirect()->back()->withErrors($validator->errors()->messages());
}
}
