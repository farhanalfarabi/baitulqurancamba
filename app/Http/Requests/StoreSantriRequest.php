<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSantriRequest extends FormRequest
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
            'jenjang' => 'required|in:SMP,SMA',
            'program' => 'required|in:Tahfizh Intensif,Regular,Tahsin,Takhassus',
            'tahun_masuk' => 'required|digits:4',
            'status' => 'required|in:aktif,alumni',
            'foto_santri' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'required|string',
            'hp_santri' => 'nullable|string|max:20',
            'nama_ayah' => 'required|string|max:255',
            'hp_ayah' => 'required|string|max:20',
            'nama_ibu' => 'required|string|max:255',
            'hp_ibu' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'jenjang.required' => 'Jenjang wajib dipilih',
            'jenjang.in' => 'Jenjang harus SMP atau SMA',
            'program.required' => 'Program wajib dipilih',
            'tahun_masuk.required' => 'Tahun masuk wajib diisi',
            'tahun_masuk.digits' => 'Tahun masuk harus 4 digit',
            'status.required' => 'Status wajib dipilih',
            'foto_santri.mimes' => 'Foto santri harus berformat jpg, jpeg, atau png',
            'foto_santri.max' => 'Ukuran foto santri maksimal 2MB',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'nama_ayah.required' => 'Nama ayah wajib diisi',
            'hp_ayah.required' => 'No. HP ayah wajib diisi',
            'nama_ibu.required' => 'Nama ibu wajib diisi',
            'hp_ibu.required' => 'No. HP ibu wajib diisi',
        ];
    }
}
