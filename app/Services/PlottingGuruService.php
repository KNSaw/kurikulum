<?php

namespace App\Services;

use App\Models\PlottingGuru;
use Exception;

class PlottingGuruService
{
    // Menampilkan daftar (dengan join nama guru dan mapel)
    public function getAll($perPage = 10)
    {
        $data = PlottingGuru::with(['karyawan', 'mapel'])->paginate($perPage);
        
        $data->getCollection()->transform(function ($item) {
            return $this->formatData($item);
        });

        return $data;
    }

    // Menambah data (No 89)
    public function create(array $data)
    {
        // Cek duplikat
        $exists = PlottingGuru::where('NIP_KARYAWAN', $data['NIP_KARYAWAN'])
            ->where('KODE_MAPEL', $data['KODE_MAPEL'])
            ->exists();

        if ($exists) {
            throw new Exception('Kombinasi Guru dan Mata Pelajaran ini sudah ada.');
        }

        // Cari ID terbaru untuk menghindari duplicate entry
        $maxId = PlottingGuru::max('ID_GURU_MAPEL');
        $newId = $maxId + 1;

        $item = new PlottingGuru();
        $item->ID_GURU_MAPEL = $newId;
        $item->NIP_KARYAWAN = $data['NIP_KARYAWAN'];
        $item->KODE_MAPEL = $data['KODE_MAPEL'];
        $item->save();

        return $this->getById($item->ID_GURU_MAPEL);
    }

    // Mengubah data (No 91)
    public function update($id, array $data)
    {
        $item = PlottingGuru::findOrFail($id);

        // Cek duplikasi (exclude data sendiri)
        $exists = PlottingGuru::where('NIP_KARYAWAN', $data['NIP_KARYAWAN'])
            ->where('KODE_MAPEL', $data['KODE_MAPEL'])
            ->where('ID_GURU_MAPEL', '!=', $id)
            ->exists();

        if ($exists) {
            throw new Exception('Kombinasi Guru dan Mata Pelajaran ini sudah ada.');
        }

        $item->NIP_KARYAWAN = $data['NIP_KARYAWAN'];
        $item->KODE_MAPEL = $data['KODE_MAPEL'];
        $item->save();

        return $this->getById($id);
    }

    // Menghapus data (No 92) - Hard Delete
    public function delete($id)
    {
        $item = PlottingGuru::findOrFail($id);
        return $item->delete();
    }

    // Mencari data (No 93) - Berdasarkan NIP atau Nama Mapel
    public function search($keyword)
    {
        $data = PlottingGuru::select('guru_mapel.*')
            ->join('mst_karyawan', 'guru_mapel.NIP_KARYAWAN', '=', 'mst_karyawan.NIP_KARYAWAN')
            ->join('mst_mapel', 'guru_mapel.KODE_MAPEL', '=', 'mst_mapel.KODE_MAPEL')
            ->where('guru_mapel.NIP_KARYAWAN', 'LIKE', "%$keyword%")
            ->orWhere('mst_mapel.NAMA_MAPEL', 'LIKE', "%$keyword%")
            ->with(['karyawan', 'mapel'])
            ->paginate(10);

        $data->getCollection()->transform(function ($item) {
            return $this->formatData($item);
        });

        return $data;
    }

    // Ambil data by ID
    public function getById($id)
    {
        $item = PlottingGuru::with(['karyawan', 'mapel'])->findOrFail($id);
        return $this->formatData($item);
    }

    // Format response
    private function formatData($item)
    {
        return [
            'id_guru_mapel' => $item->ID_GURU_MAPEL,
            'nip_karyawan' => $item->NIP_KARYAWAN,
            'nama_karyawan' => $item->karyawan->NAMA_KARYAWAN ?? '-',
            'kode_mapel' => $item->KODE_MAPEL,
            'nama_mapel' => $item->mapel->NAMA_MAPEL ?? '-',
        ];
    }
}