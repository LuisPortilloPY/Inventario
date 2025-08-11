<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreCompraRequest extends FormRequest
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
                 "condicion" => [
                     'required',
                     Rule::in(['Contado', 'Financiado']),
                 ],
                 "fecha" => [
                    'date',
                ],
                 "proveedor_id" => [
                     'required',
                     'integer',
                 ],
                 "moneda_id" => [
                     'required',
                     'integer',
                 ]
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        // debuge
        return redirect()->back()->withErrors($validator->errors()->messages());
    }
}