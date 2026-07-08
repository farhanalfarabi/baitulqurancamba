<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKontakRequest extends FormRequest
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
            'nama_wali' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'program_diminati' => 'required|in:wustha,ulya,tahfidz',
            'pesan' => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_wali.required' => 'Nama orang tua / wali wajib diisi',
            'no_telepon.required' => 'Nomor telepon / WhatsApp wajib diisi',
            'program_diminati.required' => 'Program yang diminati wajib dipilih',
            'program_diminati.in' => 'Program yang dipilih tidak valid',
            'pesan.required' => 'Pesan / pertanyaan wajib diisi',
            'pesan.max' => 'Pesan maksimal 2000 karakter',
        ];
    }
}
