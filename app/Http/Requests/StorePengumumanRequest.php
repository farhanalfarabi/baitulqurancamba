<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengumumanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'isi' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'isi.required' => 'Isi pengumuman wajib diisi',
            'isi.max' => 'Isi pengumuman maksimal 255 karakter',
        ];
    }
}
