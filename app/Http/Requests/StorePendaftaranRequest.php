<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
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
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'asal_sekolah' => 'required|string|max:255',
            'nik_santri' => 'nullable|digits:16',
            'hp_santri' => 'nullable|string|max:20',

            'nama_ayah' => 'required|string|max:255',
            'hp_ayah' => 'required|string|max:20',
            'pekerjaan_ayah' => 'required|string|max:255',
            'penghasilan_ayah' => 'required|string|max:50',

            'nama_ibu' => 'required|string|max:255',
            'hp_ibu' => 'required|string|max:20',
            'pekerjaan_ibu' => 'required|string|max:255',
            'penghasilan_ibu' => 'required|string|max:50',

            'tinggal_bersama' => 'required|string|max:255',
            'riwayat_mengaji' => 'required|string',
            'hafalan_quran' => 'required|string|max:255',
            'hobi' => 'nullable|string',
            'prestasi' => 'required|string',

            'foto_kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'foto_transkrip' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'rekaman_maryam' => 'nullable|file|mimes:mp3,wav,m4a|max:10240',
            'foto_keluarga' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'bukti_transfer' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',

            'nama_pengisi' => 'required|string|max:255',
            'persetujuan' => 'required|accepted',
            'konfirmasi_bayar' => 'required|in:sudah,belum',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'asal_sekolah.required' => 'Asal sekolah wajib diisi',
            'nik_santri.digits' => 'NIK harus 16 digit',

            'nama_ayah.required' => 'Nama ayah wajib diisi',
            'hp_ayah.required' => 'No. HP ayah wajib diisi',
            'pekerjaan_ayah.required' => 'Pekerjaan ayah wajib diisi',
            'penghasilan_ayah.required' => 'Penghasilan ayah wajib diisi',

            'nama_ibu.required' => 'Nama ibu wajib diisi',
            'hp_ibu.required' => 'No. HP ibu wajib diisi',
            'pekerjaan_ibu.required' => 'Pekerjaan ibu wajib diisi',
            'penghasilan_ibu.required' => 'Penghasilan ibu wajib diisi',

            'tinggal_bersama.required' => 'Tinggal bersama wajib diisi',
            'riwayat_mengaji.required' => 'Riwayat mengaji wajib diisi',
            'hafalan_quran.required' => 'Hafalan Quran wajib diisi',
            'prestasi.required' => 'Prestasi wajib diisi',

            'foto_kk.mimes' => 'Foto KK harus berformat jpg, jpeg, png, atau pdf',
            'foto_kk.max' => 'Ukuran foto KK maksimal 2MB',
            'foto_transkrip.mimes' => 'Foto transkrip harus berformat jpg, jpeg, png, atau pdf',
            'foto_transkrip.max' => 'Ukuran foto transkrip maksimal 2MB',
            'rekaman_maryam.mimes' => 'Rekaman harus berformat mp3, wav, atau m4a',
            'rekaman_maryam.max' => 'Ukuran rekaman maksimal 10MB',
            'foto_keluarga.mimes' => 'Foto keluarga harus berformat jpg, jpeg, atau png',
            'foto_keluarga.max' => 'Ukuran foto keluarga maksimal 2MB',
            'bukti_transfer.mimes' => 'Bukti transfer harus berformat jpg, jpeg, png, atau pdf',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 2MB',

            'nama_pengisi.required' => 'Nama pengisi wajib diisi',
            'persetujuan.accepted' => 'Anda harus menyetujui pernyataan',
            'konfirmasi_bayar.required' => 'Konfirmasi pembayaran wajib dipilih',
            'konfirmasi_bayar.in' => 'Konfirmasi pembayaran tidak valid',
        ];
    }
}
