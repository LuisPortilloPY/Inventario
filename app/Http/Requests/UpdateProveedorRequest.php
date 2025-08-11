<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class UpdateProveedorRequest extends FormRequest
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
            'razon_social' => [
                'required',
                'string',
                'min: 1',
                'max: 100',
            ],
            'cedula' => [
                'nullable',
                'string',
                'min: 1',
                'max: 20',
            ],
            'ruc' => [
                'nullable',
                'string',
                'min: 1',
                'max: 20',
            ],
            'direccion' => [
                'nullable',
                'string',
                'min: 1',
                'max: 100',
            ],
            'telefono' => [
                'nullable',
                'string',
                'min: 1',
                'max: 15',
            ],
            'correo' => [
                'nullable',
                'email',
                'string',
                'min: 1',
                'max: 15',
            ],
            'tipo' => [
                'nullable',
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
