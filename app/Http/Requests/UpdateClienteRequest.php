<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class UpdateClienteRequest extends FormRequest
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
            'id' => [
                'required',
                'integer',
                'min: 1',
            ],
            'razon_social' => [
                'required',
                'string',
                'min: 1',
                'max: 100',
            ],
            'cedula' => [
                'required',
                'string',
                'min: 1',
                'max: 20',
            ],
            'ruc' => [
                'required',
                'string',
                'min: 1',
                'max: 20',
            ],
            'direccion' => [
                'required',
                'string',
                'min: 1',
                'max: 100',
            ],
            'telefono' => [
                'required',
                'string',
                'min: 1',
                'max: 15',
            ],
            'tipo' => [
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
