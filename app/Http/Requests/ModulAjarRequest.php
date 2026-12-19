<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModulAjarRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    /**
     * 
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'id_kktp' => 'required|integer|exists:mst_kriteria_ketuntasan,ID_KKTP',
            'kegiatan_awal' => 'required|string|max:1000',
            'kegiatan_inti' => 'required|string|max:1000',
            'kegiatan_penutup' => 'required|string|max:1000',
            'lampiran_modul' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kktp.required' => 'ID KKTP harus diisi',
            'id_kktp.integer' => 'ID KKTP harus berupa angka',
            'kegiatan_awal.required' => 'Kegiatan awal harus diisi',
            'kegiatan_inti.required' => 'Kegiatan inti harus diisi',
            'kegiatan_penutup.required' => 'Kegiatan penutup harus diisi',
        ];
    }
}
