<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreVentaRequest extends FormRequest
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
            "fecha" => [
                'required',
                'date',
            ],
            "condicion" => [
                'required',
                Rule::in(['contado', 'credito']),
            ],
            "cliente_id" => [
                'required',
                'integer',
            ],
            "monto" => [
                'required',
                'numeric',
            ],
            "moneda_id" => [
                'required',
                'integer',
            ],
            'estado' => [
                'required',
                'string',
                'min: 1',
                'max: 100',
            ],
            
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        return redirect()->back()->withErrors($validator->errors()->messages());
    }
  
}
