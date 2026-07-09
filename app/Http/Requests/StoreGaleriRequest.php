<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'foto' => 'required|array|min:1',
            'foto.*' => 'required|file|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Pilih minimal satu foto untuk diupload',
            'foto.*.mimes' => 'Foto harus berformat jpg, jpeg, atau png',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5MB',
        ];
    }
}
