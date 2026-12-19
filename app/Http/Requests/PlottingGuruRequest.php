<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlottingGuruRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'NIP_KARYAWAN' => [
                'required',
                'exists:mst_karyawan,NIP_KARYAWAN',
            ],
            'KODE_MAPEL' => [
                'required',
                'exists:mst_mapel,KODE_MAPEL',
                Rule::unique('guru_mapel', 'KODE_MAPEL')
                    ->where('NIP_KARYAWAN', $this->NIP_KARYAWAN)
                    ->ignore($id, 'ID_GURU_MAPEL')
            ],
        ];
    }

    public function messages()
    {
        return [
            'NIP_KARYAWAN.required' => 'NIP Karyawan wajib diisi',
            'NIP_KARYAWAN.exists' => 'NIP Karyawan tidak ditemukan',
            'KODE_MAPEL.required' => 'Kode Mata Pelajaran wajib diisi',
            'KODE_MAPEL.exists' => 'Kode Mata Pelajaran tidak ditemukan',
            'KODE_MAPEL.unique' => 'Kombinasi Guru dan Mata Pelajaran ini sudah ada',
        ];
    }
}