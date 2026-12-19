<?php

namespace App\Services;

use App\Models\MstProtaProsem;
use App\Models\MstArahTujuanPembelajaran;
use App\Models\GuruMapel;
use App\Models\TahunAjaran;
use App\Models\Karyawan;
use App\Models\MstMapel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProtaProsemService
{
    public function getGuruMapelLogin(): ?GuruMapel
    {
        $user = Auth::user();
        return GuruMapel::where('NIP_KARYAWAN', $user->NIP_KARYAWAN)->first();
    }

    private function baseQuery(GuruMapel $guruMapel)
    {
        return MstProtaProsem::with(['atp', 'mapel', 'tahunAjaran'])
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereHas('atp', function ($q) use ($guruMapel) {
                $q->where('ID_GURU_MAPEL', $guruMapel->ID_GURU_MAPEL)
                  ->where(function ($q2) {
                      $q2->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
                  });
            });
    }

    private function format(MstProtaProsem $pp): array
    {
        return [
            'id_prota_prosem'            => $pp->ID_PROTA_PROSEM,
            'id_atp'                     => $pp->ID_ATP,
            'deskripsi_atp'              => $pp->atp?->DESKRIPSI_ATP,
            'kode_mapel'                 => $pp->KODE_MAPEL,
            'nama_mapel'                 => $pp->mapel?->NAMA_MAPEL,
            'pokok_materi'               => $pp->POKOK_MATERI,
            'alokasi_jp'                 => $pp->ALOKASI_JP,
            'alokasi_ta'                 => (string) $pp->ALOKASI_TA,
            'tahun_ajaran'               => $pp->tahunAjaran?->TA,
            'semester_ta'                => $pp->tahunAjaran?->SEMESTER,
            'alokasi_semester'           => $pp->ALOKASI_SEMESTER,
            'alokasi_bulan'              => $pp->ALOKASI_BULAN,
            'alokasi_minggu'             => $pp->ALOKASI_MINGGU,
            'nip_validator_prota_prosem' => $pp->NIP_VALIDATOR_PROTA_PROSEM,
            'is_validated'               => !is_null($pp->NIP_VALIDATOR_PROTA_PROSEM),
        ];
    }

    public function getTahunAjaranOptions(): array
    {
        return TahunAjaran::query()
            ->orderByDesc('IS_CURRENT')
            ->orderByDesc('TA')
            ->orderByDesc('SEMESTER')
            ->get()
            ->map(fn($item) => [
                'value' => (string) $item->KODE_TA,
                'label' => $item->TA . ' - ' . $item->SEMESTER,
                'is_current' => (bool) $item->IS_CURRENT,
            ])
            ->toArray();
    }

    public function getCurrentTahunAjaran(): ?array
    {
        $current = TahunAjaran::where('IS_CURRENT', 1)->first();
        
        if (!$current) {
            return null;
        }

        return [
            'kode_ta' => (string) $current->KODE_TA,
            'ta' => $current->TA,
            'semester' => $current->SEMESTER,
            'label' => $current->TA . ' - ' . $current->SEMESTER,
            'is_current' => true,
        ];
    }

    public function getSemesterOptions(): array
    {
        return [
            ['value' => 'Ganjil', 'label' => 'Semester Ganjil'],
            ['value' => 'Genap', 'label' => 'Semester Genap']
        ];
    }

    public function getAll(GuruMapel $guruMapel, ?string $kodeTa, ?string $semester): array
    {
        $query = $this->baseQuery($guruMapel);

        if ($kodeTa !== null && $kodeTa !== '') {
            $query->where('ALOKASI_TA', $kodeTa);
        }
        
        if ($semester !== null && $semester !== '') {
            $query->where('ALOKASI_SEMESTER', $semester);
        }

        $query->orderBy('KODE_MAPEL')->orderBy('ALOKASI_SEMESTER');

        return $query->get()->map(fn($pp) => $this->format($pp))->toArray();
    }

    public function store(GuruMapel $guruMapel, array $data): MstProtaProsem
    {
        $this->assertAtpOwnership($guruMapel, $data['id_atp']);

        $nextId = (MstProtaProsem::max('ID_PROTA_PROSEM') ?? 0) + 1;

        return MstProtaProsem::create([
            'ID_PROTA_PROSEM'            => $nextId,
            'ID_ATP'                     => $data['id_atp'],
            'KODE_MAPEL'                 => $data['kode_mapel'],
            'POKOK_MATERI'               => $data['pokok_materi'],
            'ALOKASI_JP'                 => $data['alokasi_jp'],
            'ALOKASI_TA'                 => (string) $data['alokasi_ta'],
            'ALOKASI_SEMESTER'           => $data['alokasi_semester'],
            'ALOKASI_BULAN'              => $data['alokasi_bulan'],
            'ALOKASI_MINGGU'             => $data['alokasi_minggu'],
            'NIP_VALIDATOR_PROTA_PROSEM' => null,
            'IS_DELETE'                  => 0,
        ]);
    }

    public function update(GuruMapel $guruMapel, int $id, array $data): MstProtaProsem
    {
        $pp = $this->findOrFail($guruMapel, $id);

        if (isset($data['pokok_materi']))    $pp->POKOK_MATERI     = $data['pokok_materi'];
        if (isset($data['alokasi_jp']))       $pp->ALOKASI_JP       = $data['alokasi_jp'];
        if (isset($data['alokasi_bulan']))    $pp->ALOKASI_BULAN    = $data['alokasi_bulan'];
        if (isset($data['alokasi_minggu']))   $pp->ALOKASI_MINGGU   = $data['alokasi_minggu'];
        if (isset($data['alokasi_ta']))       $pp->ALOKASI_TA       = (string) $data['alokasi_ta'];
        if (isset($data['alokasi_semester'])) $pp->ALOKASI_SEMESTER = $data['alokasi_semester'];

        $pp->save();
        return $pp->fresh(['atp', 'mapel', 'tahunAjaran']);
    }

    // SOFT DELETE - Set IS_DELETE = 1
    public function destroy(GuruMapel $guruMapel, int $id): void
    {
        $pp = $this->findOrFail($guruMapel, $id);
        $pp->IS_DELETE = 1;
        $pp->save();
    }

    public function search(GuruMapel $guruMapel, string $keyword): array
    {
        $query = $this->baseQuery($guruMapel);

        $query->where(function ($q) use ($keyword) {
            $q->where('KODE_MAPEL', 'like', '%' . $keyword . '%')
              ->orWhereHas('mapel', function ($q2) use ($keyword) {
                  $q2->where('NAMA_MAPEL', 'like', '%' . $keyword . '%');
              });
        });

        $query->orderBy('KODE_MAPEL')->orderBy('ALOKASI_SEMESTER');

        return $query->get()->map(fn($pp) => $this->format($pp))->toArray();
    }

    public function findOrFail(GuruMapel $guruMapel, int $id): MstProtaProsem
    {
        $pp = MstProtaProsem::where('ID_PROTA_PROSEM', $id)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereHas('atp', function ($q) use ($guruMapel) {
                $q->where('ID_GURU_MAPEL', $guruMapel->ID_GURU_MAPEL);
            })
            ->first();

        if (!$pp) {
            abort(404, 'Data tidak ditemukan atau Anda tidak memiliki akses.');
        }

        return $pp;
    }

    private function assertAtpOwnership(GuruMapel $guruMapel, int $idAtp): void
    {
        $valid = MstArahTujuanPembelajaran::where('ID_ATP', $idAtp)
            ->where('ID_GURU_MAPEL', $guruMapel->ID_GURU_MAPEL)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->exists();

        if (!$valid) {
            abort(403, 'ATP tidak ditemukan atau bukan milik Anda.');
        }
    }

    // ========== EXPORT PDF PER MAPEL ==========

    public function getForExport(string $kodeMapel, ?string $kodeTa = null): array
    {
        $query = MstProtaProsem::with(['atp', 'mapel', 'tahunAjaran'])
            ->where('KODE_MAPEL', $kodeMapel)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereNotNull('NIP_VALIDATOR_PROTA_PROSEM');

        if ($kodeTa) {
            $query->where('ALOKASI_TA', $kodeTa);
        }

        return $query->orderBy('ALOKASI_SEMESTER')
            ->orderBy('ALOKASI_BULAN')
            ->get()
            ->map(fn($pp) => $this->format($pp))
            ->toArray();
    }

    public function generatePdf(string $kodeMapel, ?string $kodeTa = null)
    {
        $mapel = MstMapel::where('KODE_MAPEL', $kodeMapel)->first();
        if (!$mapel) {
            abort(404, 'Mata pelajaran tidak ditemukan');
        }

        $guruMapel = GuruMapel::where('KODE_MAPEL', $kodeMapel)->first();
        $guruName = 'Guru Mapel';
        
        if ($guruMapel && $guruMapel->NIP_KARYAWAN) {
            $karyawan = Karyawan::where('NIP_KARYAWAN', $guruMapel->NIP_KARYAWAN)->first();
            $guruName = $karyawan?->NAMA_KARYAWAN ?? 'Guru Mapel';
        }

        $data = $this->getForExport($kodeMapel, $kodeTa);

        if (empty($data)) {
            abort(404, 'Tidak ada data Prota & Prosem yang sudah tervalidasi untuk mata pelajaran ini');
        }

        $tahunAjaran = null;
        if ($kodeTa) {
            $tahunAjaran = TahunAjaran::find($kodeTa);
        }

        $pdf = Pdf::loadView('pdf.prota-prosem', [
            'mapel' => $mapel,
            'guruName' => $guruName,
            'data' => $data,
            'tahunAjaran' => $tahunAjaran,
            'generatedAt' => now()->format('d F Y H:i'),
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    // ========== EXPORT PDF SEMUA DATA ==========

    public function getAllForExport(?string $kodeTa = null): array
    {
        $query = MstProtaProsem::with(['atp', 'mapel', 'tahunAjaran'])
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereNotNull('NIP_VALIDATOR_PROTA_PROSEM');

        if ($kodeTa) {
            $query->where('ALOKASI_TA', $kodeTa);
        }

        return $query->orderBy('KODE_MAPEL')
            ->orderBy('ALOKASI_SEMESTER')
            ->orderBy('ALOKASI_BULAN')
            ->get()
            ->map(fn($pp) => $this->format($pp))
            ->toArray();
    }

    public function generatePdfAll(?string $kodeTa = null)
    {
        $data = $this->getAllForExport($kodeTa);

        if (empty($data)) {
            abort(404, 'Tidak ada data Prota & Prosem yang sudah tervalidasi');
        }

        $tahunAjaran = null;
        if ($kodeTa) {
            $tahunAjaran = TahunAjaran::find($kodeTa);
        }

        $user = Auth::user();
        $guruName = $user?->NAMA_KARYAWAN ?? 'Guru';

        $pdf = Pdf::loadView('pdf.prota-prosem-all', [
            'data' => $data,
            'guruName' => $guruName,
            'tahunAjaran' => $tahunAjaran,
            'generatedAt' => now()->format('d F Y H:i'),
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }
}