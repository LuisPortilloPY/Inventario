<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class StoreSubCategoriaRequest extends FormRequest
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
                'max: 60',
            ],
            'categoria_id' => [
                'required',
                'integer',
                'min: 1',
            ],
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        return redirect()->back()->withErrors($validator->errors()->messages());
    }
}
