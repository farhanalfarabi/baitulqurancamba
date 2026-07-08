<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuruRequest extends FormRequest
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
            'nama_lengkap' => 'required|string|max:255',
            'bidang_mengajar' => 'required|string|max:255',
            'jenis_guru' => 'required|in:Agama,Umum',
            'no_hp' => 'required|string|max:20',
            'status' => 'required|in:Aktif,Tidak Aktif',
            'foto_guru' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'bank' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:50',
            'pendidikan_terakhir' => 'required|string|max:255',
            'tanggal_bergabung' => 'required|date',
            'email' => 'nullable|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'bidang_mengajar.required' => 'Bidang mengajar wajib diisi',
            'jenis_guru.required' => 'Jenis guru wajib dipilih',
            'jenis_guru.in' => 'Jenis guru tidak valid',
            'no_hp.required' => 'No. HP wajib diisi',
            'status.required' => 'Status wajib dipilih',
            'foto_guru.mimes' => 'Foto harus berformat jpg, jpeg, atau png',
            'foto_guru.max' => 'Ukuran foto maksimal 2MB',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib diisi',
            'tanggal_bergabung.required' => 'Tanggal bergabung wajib diisi',
            'email.email' => 'Format email tidak valid',
        ];
    }
}
