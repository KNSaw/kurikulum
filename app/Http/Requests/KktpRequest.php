<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KktpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules untuk store dan update KKTP
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'id_atp'             => 'required|integer',
            'id_modul_ajar'      => 'required|integer',
            'interval_nilai'     => 'required|string|max:100',
            'deskripsi_interval' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id_atp.required'          => 'ID ATP harus diisi',
            'id_atp.integer'           => 'ID ATP harus berupa angka',
            'id_modul_ajar.required'   => 'ID Modul Ajar harus diisi',
            'id_modul_ajar.integer'    => 'ID Modul Ajar harus berupa angka',
            'interval_nilai.required'  => 'Interval nilai harus diisi',
            'interval_nilai.max'       => 'Interval nilai maksimal 100 karakter',
        ];
    }
}
