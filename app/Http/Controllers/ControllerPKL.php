<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\PklSiswa;
use App\Models\Karyawan;
use App\Models\MstSiswa;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ControllerPKL extends Controller
{
    public function show(Request $request, $id)
    {
        $pkl = $this->getAccessiblePklQuery($request)
            ->with(['siswa', 'pembimbing', 'mitra'])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => $pkl
        ], 200);
    }

    public function assignPembimbing(Request $request, $id)
    {
        $request->validate([
            'NIP_KARYAWAN' => 'required|exists:mst_karyawan,NIP_KARYAWAN',
            'confirm'      => 'required|accepted',
        ], [
            'NIP_KARYAWAN.required' => 'NIP Karyawan wajib diisi',
            'NIP_KARYAWAN.exists'   => 'NIP Karyawan tidak ditemukan',
            'confirm.required'      => 'Konfirmasi tindakan wajib diisi',
            'confirm.accepted'      => 'Penugasan pembimbing harus dikonfirmasi terlebih dahulu',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            if ($pkl->STATUS_PKL_SISWA === 'Dibatalkan') {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'PKL yang sudah dibatalkan tidak dapat diberi pembimbing'
                ], 400);
            }

            $pembimbingBaru = Karyawan::where('NIP_KARYAWAN', $request->NIP_KARYAWAN)->first();

            if (!$pembimbingBaru) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data guru/pembimbing baru tidak ditemukan'
                ], 404);
            }

            if ((string) $pkl->NIP_KARYAWAN === (string) $request->NIP_KARYAWAN) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pembimbing baru sama dengan pembimbing saat ini'
                ], 400);
            }

            if (!is_null($pkl->NIP_KARYAWAN)) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Penugasan pembimbing sudah ada. Gunakan fitur ubah penugasan pembimbing.'
                ], 400);
            }

            $pkl->update([
                'NIP_KARYAWAN' => $request->NIP_KARYAWAN
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pembimbing berhasil ditugaskan',
                'data'    => [
                    'sesudah' => $pkl->fresh()->load(['pembimbing', 'siswa', 'mitra'])
                ]
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Data PKL siswa tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menugaskan pembimbing',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function updatePembimbing(Request $request, $id)
    {
        $request->validate([
            'NIP_KARYAWAN' => 'required|exists:mst_karyawan,NIP_KARYAWAN',
            'confirm'      => 'required|accepted',
        ], [
            'NIP_KARYAWAN.required' => 'NIP Karyawan wajib diisi',
            'NIP_KARYAWAN.exists'   => 'NIP Karyawan tidak ditemukan',
            'confirm.required'      => 'Konfirmasi tindakan wajib diisi',
            'confirm.accepted'      => 'Pengalihan pembimbing harus dikonfirmasi terlebih dahulu',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            if ($pkl->STATUS_PKL_SISWA === 'Dibatalkan') {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'PKL yang sudah dibatalkan tidak dapat dialihkan pembimbingnya'
                ], 400);
            }

            if (is_null($pkl->NIP_KARYAWAN)) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Belum ada pembimbing yang ditugaskan. Gunakan fitur tambah penugasan pembimbing.'
                ], 400);
            }

            $pembimbingBaru = Karyawan::where('NIP_KARYAWAN', $request->NIP_KARYAWAN)->first();

            if (!$pembimbingBaru) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data guru/pembimbing baru tidak ditemukan'
                ], 404);
            }

            if ((string) $pkl->NIP_KARYAWAN === (string) $request->NIP_KARYAWAN) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Pembimbing baru sama dengan pembimbing saat ini'
                ], 400);
            }

            $nipLama = $pkl->NIP_KARYAWAN;

            $pkl->update([
                'NIP_KARYAWAN' => $request->NIP_KARYAWAN
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pengalihan pembimbing berhasil dilakukan',
                'data'    => [
                    'sebelum' => [
                        'NIP_KARYAWAN_LAMA' => $nipLama,
                    ],
                    'sesudah' => $pkl->fresh()->load(['pembimbing', 'siswa', 'mitra'])
                ]
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Data PKL siswa tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat mengalihkan pembimbing',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getPembimbingByTA($kode_ta)
    {
        try {
            $pembimbing = Karyawan::whereHas('pklSiswa', function ($q) use ($kode_ta) {
                    $q->where('KODE_TA', $kode_ta);
                })
                ->select('mst_karyawan.*')
                ->withCount(['pklSiswa as jumlah_siswa' => function ($q) use ($kode_ta) {
                    $q->where('KODE_TA', $kode_ta);
                }])
                ->orderBy('jumlah_siswa', 'asc')
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $pembimbing
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengambil data pembimbing',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function downloadFormatLaporan()
    {
        try {
            $phpWord = new PhpWord();

            $phpWord->setDefaultFontName('Times New Roman');
            $phpWord->setDefaultFontSize(12);

            $section = $phpWord->addSection([
                'marginTop' => 1440,
                'marginRight' => 1440,
                'marginBottom' => 1440,
                'marginLeft' => 1440,
            ]);

            $section->addText(
                'FORMAT RESMI LAPORAN PKL',
                ['bold' => true, 'size' => 16],
                ['alignment' => 'center']
            );

            $section->addText(
                'SMK BOPKRI 2 YOGYAKARTA',
                ['bold' => true, 'size' => 12],
                ['alignment' => 'center']
            );

            $section->addTextBreak(1);

            $section->addText('Sistematika Dokumen', ['bold' => true]);

            $items = [
                '1. Halaman Judul',
                '2. Lembar Pengesahan',
                '3. Kata Pengantar',
                '4. Daftar Isi',
                '5. BAB I Pendahuluan',
                '6. BAB II Profil Mitra PKL',
                '7. BAB III Pelaksanaan PKL',
                '8. BAB IV Penutup',
                '9. Lampiran',
            ];

            foreach ($items as $item) {
                $section->addText($item);
            }

            $section->addTextBreak(1);

            $section->addText('Identitas Siswa', ['bold' => true]);
            $section->addText('Nama Siswa  : ........................................');
            $section->addText('NISN        : ........................................');
            $section->addText('Kelas       : ........................................');
            $section->addText('Mitra PKL   : ........................................');
            $section->addText('Pembimbing  : ........................................');

            $section->addTextBreak(1);

            $section->addText('Catatan', ['bold' => true]);
            $section->addText('Gunakan format penulisan resmi sekolah.');
            $section->addText('Simpan dokumen akhir dalam bentuk DOCX atau PDF sesuai kebutuhan sekolah.');

            $fileName = 'format_laporan_pkl_resmi.docx';
            $tempPath = storage_path('app/' . $fileName);

            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($tempPath);

            return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyiapkan format laporan PKL.',
                'debug' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function removePembimbing(Request $request, $id)
    {
        $request->validate([
            'confirm' => 'required|accepted',
        ], [
            'confirm.required' => 'Konfirmasi tindakan wajib diisi',
            'confirm.accepted' => 'Penghapusan penugasan pembimbing harus dikonfirmasi terlebih dahulu',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            if ($pkl->STATUS_PKL_SISWA === 'Dibatalkan') {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'PKL yang sudah dibatalkan tidak dapat dihapus penugasan pembimbingnya'
                ], 400);
            }

            if (is_null($pkl->NIP_KARYAWAN)) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Belum ada pembimbing yang ditugaskan'
                ], 400);
            }

            $nipLama = $pkl->NIP_KARYAWAN;

            $pkl->update([
                'NIP_KARYAWAN' => null
            ]);

            DB::commit();

            return response()->json([
                    'status'  => 'success',
                    'message' => 'Penugasan pembimbing berhasil dihapus',
                    'data'    => [
                        'NIP_KARYAWAN_SEBELUM' => $nipLama,
                        'sesudah' => $pkl->fresh()->load(['siswa', 'pembimbing', 'mitra'])
                    ]
                ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Data PKL siswa tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menghapus penugasan pembimbing',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function cancelPKL(Request $request, $id)
    {
        $request->merge([
            'confirm' => $request->has('confirm') ? $request->input('confirm') : true,
        ]);

        $request->validate([
            'confirm' => 'required|accepted',
        ], [
            'confirm.required' => 'Konfirmasi tindakan wajib diisi',
            'confirm.accepted' => 'Pembatalan penempatan PKL harus dikonfirmasi terlebih dahulu',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            if ($pkl->STATUS_PKL_SISWA === 'Dibatalkan') {
                DB::rollBack();

                return response()->json([
                    'status' => 'error',
                    'message' => 'Penempatan PKL sudah dibatalkan sebelumnya',
                ], 400);
            }

            $pkl->update([
                'STATUS_PKL_SISWA' => 'Dibatalkan',
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Penempatan PKL berhasil dibatalkan',
                'data' => $pkl->fresh()->load(['siswa', 'pembimbing', 'mitra']),
            ], 200);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Data PKL siswa tidak ditemukan',
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat membatalkan penempatan PKL',
                'debug' => app()->environment('local') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function searchPKL(Request $request)
    {
        try {
            $keyword = $request->query('q');

            $data = $this->getAccessiblePklQuery($request)
                ->with(['siswa', 'pembimbing', 'mitra'])
                ->where('STATUS_PKL_SISWA', '!=', 'Dibatalkan')
                ->when(filled($keyword), function ($query) use ($keyword) {
                    $query->whereHas('siswa', function ($q) use ($keyword) {
                        $q->where('NISN_SISWA', 'like', "%{$keyword}%")
                            ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$keyword}%");
                    });
                })
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mencari data',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    private function getAccessiblePklQuery(Request $request)
    {
        $user = $request->user();

        $query = PklSiswa::query();

        if ($user instanceof MstSiswa) {
            $query->where('ID_SISWA_TETAP', $user->ID_SISWA_TETAP);
        }

        return $query;
    }

    public function resetNilai($id)
    {
        DB::beginTransaction();

        try {
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            if (is_null($pkl->NILAI_PKL) && is_null($pkl->LINK_LAPORAN_PKL)) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Nilai dan laporan sudah kosong'
                ], 400);
            }

            $pkl->update([
                'NILAI_PKL' => null,
                'LINK_LAPORAN_PKL' => null
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Nilai PKL berhasil direset',
                'data'    => $pkl->fresh()->load(['siswa', 'pembimbing', 'mitra'])
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Data PKL tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    private function resolveActiveTaCode()
    {
        return DB::table('ref_ta')
            ->where('IS_CURRENT', 1)
            ->value('KODE_TA');
    }

    private function nextPklSiswaId(): int
    {
        return ((int) PklSiswa::max('ID_PKL_SISWA')) + 1;
    }

    private function docxContentTypesXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">',
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>',
            '<Default Extension="xml" ContentType="application/xml"/>',
            '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>',
            '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>',
            '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>',
            '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>',
            '<Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>',
            '<Override PartName="/word/webSettings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.webSettings+xml"/>',
            '<Override PartName="/word/fontTable.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.fontTable+xml"/>',
            '<Override PartName="/word/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>',
            '</Types>',
        ]);
    }

    private function docxRelsXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">',
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>',
            '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>',
            '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>',
            '</Relationships>',
        ]);
    }

    private function docxDocumentRelsXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">',
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>',
            '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>',
            '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/webSettings" Target="webSettings.xml"/>',
            '<Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/fontTable" Target="fontTable.xml"/>',
            '<Relationship Id="rId5" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>',
            '</Relationships>',
        ]);
    }

    private function docxAppXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">',
            '<Application>Microsoft Office Word</Application>',
            '<DocSecurity>0</DocSecurity>',
            '<ScaleCrop>false</ScaleCrop>',
            '<HeadingPairs><vt:vector size="2" baseType="variant"><vt:variant><vt:lpstr>Title</vt:lpstr></vt:variant><vt:variant><vt:i4>1</vt:i4></vt:variant></vt:vector></HeadingPairs>',
            '<TitlesOfParts><vt:vector size="1" baseType="lpstr"><vt:lpstr>Format Laporan PKL</vt:lpstr></vt:vector></TitlesOfParts>',
            '<Company>SMK BOPKRI 2 Yogyakarta</Company>',
            '<LinksUpToDate>false</LinksUpToDate>',
            '<SharedDoc>false</SharedDoc>',
            '<HyperlinksChanged>false</HyperlinksChanged>',
            '<AppVersion>16.0000</AppVersion>',
            '</Properties>',
        ]);
    }

    private function docxCoreXml(): string
    {
        $timestamp = now()->utc()->format('Y-m-d\TH:i:s\Z');

        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">',
            '<dc:title>Format Laporan PKL</dc:title>',
            '<dc:creator>PPSP Kurikulum 2</dc:creator>',
            '<cp:lastModifiedBy>PPSP Kurikulum 2</cp:lastModifiedBy>',
            '<dcterms:created xsi:type="dcterms:W3CDTF">' . $timestamp . '</dcterms:created>',
            '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $timestamp . '</dcterms:modified>',
            '</cp:coreProperties>',
        ]);
    }

    private function docxStylesXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">',
            '<w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri" w:eastAsia="Calibri" w:cs="Calibri"/><w:sz w:val="22"/><w:szCs w:val="22"/></w:rPr></w:rPrDefault><w:pPrDefault/></w:docDefaults>',
            '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/></w:style>',
            '<w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:basedOn w:val="Normal"/><w:qFormat/><w:pPr><w:jc w:val="center"/><w:spacing w:after="200"/></w:pPr><w:rPr><w:b/><w:sz w:val="32"/><w:szCs w:val="32"/></w:rPr></w:style>',
            '<w:style w:type="paragraph" w:styleId="Subtitle"><w:name w:val="Subtitle"/><w:basedOn w:val="Normal"/><w:qFormat/><w:pPr><w:jc w:val="center"/><w:spacing w:after="160"/></w:pPr><w:rPr><w:b/><w:sz w:val="24"/><w:szCs w:val="24"/></w:rPr></w:style>',
            '<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:qFormat/><w:pPr><w:spacing w:before="240" w:after="120"/></w:pPr><w:rPr><w:b/></w:rPr></w:style>',
            '</w:styles>',
        ]);
    }

    private function docxSettingsXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">',
            '<w:zoom w:percent="100"/>',
            '<w:defaultTabStop w:val="720"/>',
            '<w:compat/>',
            '</w:settings>',
        ]);
    }

    private function docxWebSettingsXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<w:webSettings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"/>',
        ]);
    }

    private function docxFontTableXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<w:fonts xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">',
            '<w:font w:name="Calibri"><w:family w:val="swiss"/><w:pitch w:val="variable"/><w:charset w:val="00"/></w:font>',
            '</w:fonts>',
        ]);
    }

    private function docxThemeXml(): string
    {
        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="Office Theme">',
            '<a:themeElements>',
            '<a:clrScheme name="Office"><a:dk1><a:sysClr val="windowText" lastClr="000000"/></a:dk1><a:lt1><a:sysClr val="window" lastClr="FFFFFF"/></a:lt1><a:dk2><a:srgbClr val="1F497D"/></a:dk2><a:lt2><a:srgbClr val="EEECE1"/></a:lt2><a:accent1><a:srgbClr val="4F81BD"/></a:accent1><a:accent2><a:srgbClr val="C0504D"/></a:accent2><a:accent3><a:srgbClr val="9BBB59"/></a:accent3><a:accent4><a:srgbClr val="8064A2"/></a:accent4><a:accent5><a:srgbClr val="4BACC6"/></a:accent5><a:accent6><a:srgbClr val="F79646"/></a:accent6><a:hlink><a:srgbClr val="0000FF"/></a:hlink><a:folHlink><a:srgbClr val="800080"/></a:folHlink></a:clrScheme>',
            '<a:fontScheme name="Office"><a:majorFont><a:latin typeface="Calibri"/></a:majorFont><a:minorFont><a:latin typeface="Calibri"/></a:minorFont></a:fontScheme>',
            '<a:fmtScheme name="Office"><a:fillStyleLst/><a:lnStyleLst/><a:effectStyleLst/><a:bgFillStyleLst/></a:fmtScheme>',
            '</a:themeElements>',
            '</a:theme>',
        ]);
    }

    private function docxDocumentXml(): string
    {
        $paragraphs = [
            ['FORMAT RESMI LAPORAN PKL', 'Title'],
            ['SMK BOPKRI 2 YOGYAKARTA', 'Subtitle'],
            ['', null],
            ['Sistematika Dokumen', 'Heading1'],
            ['1. Halaman Judul', null],
            ['2. Lembar Pengesahan', null],
            ['3. Kata Pengantar', null],
            ['4. Daftar Isi', null],
            ['5. BAB I Pendahuluan', null],
            ['6. BAB II Profil Mitra PKL', null],
            ['7. BAB III Pelaksanaan PKL', null],
            ['8. BAB IV Penutup', null],
            ['9. Lampiran', null],
            ['', null],
            ['Identitas Siswa', 'Heading1'],
            ['Nama Siswa  : ........................................', null],
            ['NISN        : ........................................', null],
            ['Kelas       : ........................................', null],
            ['Mitra PKL   : ........................................', null],
            ['Pembimbing  : ........................................', null],
            ['', null],
            ['Catatan', 'Heading1'],
            ['Gunakan format penulisan resmi sekolah.', null],
            ['Simpan dokumen akhir dalam bentuk DOCX atau PDF sesuai kebutuhan sekolah.', null],
        ];

        $body = collect($paragraphs)->map(function (array $paragraph) {
            [$text, $style] = $paragraph;

            if ($text === '') {
                return '<w:p/>';
            }

            $escaped = htmlspecialchars($text, ENT_XML1);
            $styleXml = $style ? '<w:pPr><w:pStyle w:val="' . $style . '"/></w:pPr>' : '';

            return '<w:p>' . $styleXml . '<w:r><w:t xml:space="preserve">' . $escaped . '</w:t></w:r></w:p>';
        })->implode('');

        return implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<w:document xmlns:wpc="http://schemas.microsoft.com/office/word/2010/wordprocessingCanvas" xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:m="http://schemas.openxmlformats.org/officeDocument/2006/math" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:wp14="http://schemas.microsoft.com/office/word/2010/wordprocessingDrawing" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:w10="urn:schemas-microsoft-com:office:word" xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml" xmlns:wpg="http://schemas.microsoft.com/office/word/2010/wordprocessingGroup" xmlns:wpi="http://schemas.microsoft.com/office/word/2010/wordprocessingInk" xmlns:wne="http://schemas.microsoft.com/office/word/2006/wordml" xmlns:wps="http://schemas.microsoft.com/office/word/2010/wordprocessingShape" mc:Ignorable="w14 wp14">',
            '<w:body>',
            $body,
            '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440" w:header="708" w:footer="708" w:gutter="0"/></w:sectPr>',
            '</w:body>',
            '</w:document>',
        ]);
    }

    public function storePlotting(Request $request)
    {
        $request->merge([
            'ID_SISWA_TETAP' => $request->input('ID_SISWA_TETAP', $request->input('siswa_id')),
            'ID_MITRA_PKL' => $request->input('ID_MITRA_PKL', $request->input('mitra_id')),
            'confirm' => $request->has('confirm') ? $request->input('confirm') : true,
            'tanggal_mulai' => $request->input('tanggal_mulai', $request->input('TGL_MULAI_PKL_SISWA')),
            'tanggal_selesai' => $request->input('tanggal_selesai', $request->input('TGL_SELESAI_PKL_SISWA')),
        ]);

        // 1. Validasi Input
        $request->validate([
            'ID_SISWA_TETAP' => 'required|exists:mst_siswa,ID_SISWA_TETAP',
            'ID_MITRA_PKL'   => 'required|exists:mitra_pkl,ID_MITRA_PKL',
            'confirm'        => 'required|accepted', // Ini untuk "Confirmation Dialog"
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ], [
            'ID_SISWA_TETAP.required' => 'Pilih siswa terlebih dahulu!',
            'ID_MITRA_PKL.required'   => 'Pilih mitra PKL terlebih dahulu!',
            'confirm.accepted'        => 'Anda harus menyetujui konfirmasi sebelum menyimpan.',
        ]);

        DB::beginTransaction();

        try {
            $siswa = MstSiswa::findOrFail($request->ID_SISWA_TETAP);

            PklSiswa::create([
                'ID_PKL_SISWA' => $this->nextPklSiswaId(),
                'ID_SISWA_TETAP' => $request->ID_SISWA_TETAP,
                'ID_MITRA_PKL'   => $request->ID_MITRA_PKL,
                'KODE_TA'        => $siswa->KODE_TA ?? $this->resolveActiveTaCode(),
                'STATUS_PKL_SISWA' => 'Aktif',
                'TGL_MULAI_PKL_SISWA' => $request->filled('tanggal_mulai') ? $request->tanggal_mulai : now(),
                'TGL_SELESAI_PKL_SISWA' => $request->filled('tanggal_selesai') ? $request->tanggal_selesai : null,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Plotting PKL siswa berhasil disimpan!'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal melakukan plotting: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updatePlotting(Request $request, $id)
    {
        $request->merge([
            'ID_SISWA_TETAP' => $request->input('ID_SISWA_TETAP', $request->input('siswa_id')),
            'ID_MITRA_PKL' => $request->input('ID_MITRA_PKL', $request->input('mitra_id')),
            'confirm' => $request->has('confirm') ? $request->input('confirm') : true,
            'tanggal_mulai' => $request->input('tanggal_mulai', $request->input('TGL_MULAI_PKL_SISWA')),
            'tanggal_selesai' => $request->input('tanggal_selesai', $request->input('TGL_SELESAI_PKL_SISWA')),
        ]);

        $request->validate([
            'ID_SISWA_TETAP' => 'required|exists:mst_siswa,ID_SISWA_TETAP',
            'ID_MITRA_PKL'   => 'required|exists:mitra_pkl,ID_MITRA_PKL',
            'confirm'        => 'required|accepted',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ], [
            'ID_SISWA_TETAP.required' => 'Pilih siswa terlebih dahulu!',
            'ID_MITRA_PKL.required'   => 'Pilih mitra PKL terlebih dahulu!',
            'confirm.accepted'        => 'Anda harus menyetujui konfirmasi sebelum menyimpan.',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::findOrFail($id);
            $siswa = MstSiswa::findOrFail($request->ID_SISWA_TETAP);

            $pkl->update([
                'ID_SISWA_TETAP' => $request->ID_SISWA_TETAP,
                'ID_MITRA_PKL'   => $request->ID_MITRA_PKL,
                'KODE_TA'        => $siswa->KODE_TA ?? $pkl->KODE_TA ?? $this->resolveActiveTaCode(),
                'TGL_MULAI_PKL_SISWA' => $request->filled('tanggal_mulai') ? $request->tanggal_mulai : $pkl->TGL_MULAI_PKL_SISWA,
                'TGL_SELESAI_PKL_SISWA' => $request->filled('tanggal_selesai') ? $request->tanggal_selesai : null,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Plotting PKL siswa berhasil diperbarui!',
                'data' => $pkl->fresh()->load(['siswa', 'pembimbing', 'mitra']),
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Data PKL siswa tidak ditemukan',
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui plotting: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function inputNilaiAkhir(Request $request, $id)
    {
        // Validasi input: Nilai harus antara 0-100
        $request->validate([
            'NILAI_PKL' => 'required|numeric|min:0|max:100',
            'LINK_LAPORAN_PKL' => 'nullable|url',
        ], [
            'NILAI_PKL.required' => 'Nilai PKL wajib diisi!',
            'NILAI_PKL.numeric' => 'Nilai harus berupa angka!',
            'NILAI_PKL.max' => 'Nilai maksimal adalah 100!',
        ]);

        try {

            $pkl = PklSiswa::findOrFail($id);
            
            // Mengisi kolom NILAI_PKL dan mengubah status PKL menjadi selesai
            $pkl->update([
                'NILAI_PKL' => $request->NILAI_PKL,
                'LINK_LAPORAN_PKL' => $request->LINK_LAPORAN_PKL,
                'STATUS_PKL_SISWA' => 'Selesai' 
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Nilai Akhir PKL berhasil diinput dan status diperbarui!',
                'data' => $pkl
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menginput nilai akhir: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadLaporan(Request $request, $id)
    {
        // Error Handling: Validasi file harus PDF dan maksimal 20MB (Kalau mau ganti size MB-nya, ganti "10240"-nya 10 x 1024 = 10240 KB)
        $request->validate([
            'file_laporan' => 'required|file|mimes:pdf|max:10240',
        ], [
            'file_laporan.required' => 'File laporan wajib dipilih!',
            'file_laporan.mimes' => 'Format file harus PDF!',
            'file_laporan.max' => 'Ukuran file maksimal adalah 2MB!',
        ]);

        try {
            $pkl = PklSiswa::findOrFail($id);

            // Proses Simpan File
            if ($request->hasFile('file_laporan')) {
                $file = $request->file('file_laporan');
                
                $namaFile = 'laporan_pkl_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                $path = $file->storeAs('laporan_pkl', $namaFile, 'public');

                $pkl->update([
                    'JUDUL_LAPORAN_PKL' => $file->getClientOriginalName(),
                    'LINK_LAPORAN_PKL' => url('storage/' . $path),
                    'STATUS_PKL_SISWA' => 'Aktif'
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Laporan PDF berhasil diunggah!',
                    'url' => url('storage/' . $path)
                ], 200);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal unggah file: ' . $e->getMessage()
            ], 500);
        }
    }

    public function accPembimbing(Request $request, $id)
    {
        $request->validate([
            'confirm' => 'required|accepted',
        ], [
            'confirm.accepted' => 'Anda harus mengonfirmasi persetujuan laporan ini.',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::findOrFail($id);

            if (!$pkl->LINK_LAPORAN_PKL) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Laporan belum diunggah oleh siswa, tidak bisa di-ACC.'
                ], 400);
            }

            $pkl->update([
                'STATUS_PKL_SISWA' => 'ACC Pembimbing'
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Status laporan berhasil diperbarui menjadi ACC Pembimbing!',
                'data'    => $pkl->fresh()
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Data PKL tidak ditemukan.'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifikasiAkhir(Request $request, $id)
    {
        //Validasi: Koordinator harus menekan tombol konfirmasi di UI
        $request->validate([
            'confirm_final' => 'required|accepted',
        ]);

        DB::beginTransaction();

        try {
            $pkl = PklSiswa::findOrFail($id);

            // Cek apakah statusnya sudah 'ACC Pembimbing'
            if ($pkl->STATUS_PKL_SISWA !== 'ACC Pembimbing') {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Laporan belum di-ACC oleh Pembimbing, tidak bisa verifikasi akhir.'
                ], 400);
            }

            $pkl->update([
                'STATUS_PKL_SISWA' => 'Selesai' 
            ]);

            if (Schema::hasTable('mst_koleksi_laporan')) {
                $exists = DB::table('mst_koleksi_laporan')
                    ->where('ID_PKL_SISWA', $pkl->ID_PKL_SISWA)
                    ->exists();

                if (! $exists) {
                    $nextId = ((int) DB::table('mst_koleksi_laporan')->max('ID_MST_LAPORAN')) + 1;

                    DB::table('mst_koleksi_laporan')->insert([
                        'ID_MST_LAPORAN' => $nextId,
                        'ID_PKL_SISWA' => $pkl->ID_PKL_SISWA,
                        'IS_DELETE' => 0,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Laporan telah diverifikasi koordinator dan proses PKL Selesai!',
                'data'    => $pkl->fresh()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadFormatPenilaian($id)
    {
        try {
            // 1. Ambil data PKL beserta relasinya
            $pkl = PklSiswa::with(['siswa', 'pembimbing', 'mitra'])->findOrFail($id);

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Format Penilaian PKL');

            // 2. Header / Judul
            $sheet->setCellValue('A1', 'FORMAT PENILAIAN PRAKTIK KERJA LAPANGAN (PKL)');
            $sheet->mergeCells('A1:C1');
            $sheet->getStyle('A1')->getFont()->setBold(true);

            // 3. Identitas Siswa & Mitra
            $sheet->setCellValue('A3', 'Nama Siswa');
            $sheet->setCellValue('B3', ': ' . $pkl->siswa->NAMA_SISWA_TETAP);
            
            $sheet->setCellValue('A4', 'NISN');
            $sheet->setCellValue('B4', ': ' . $pkl->siswa->NISN_SISWA);

            $sheet->setCellValue('A5', 'Tempat PKL');
            $sheet->setCellValue('B5', ': ' . ($pkl->mitra->NAMA_MITRA_PKL ?? '-'));

            $sheet->setCellValue('A6', 'Guru Pembimbing');
            $sheet->setCellValue('B6', ': ' . ($pkl->pembimbing->NAMA_KARYAWAN ?? '-'));

            // 4. Tabel Penilaian (Template Kosong)
            $sheet->setCellValue('A8', 'No');
            $sheet->setCellValue('B8', 'Aspek Penilaian');
            $sheet->setCellValue('C8', 'Nilai (0-100)');

            $komponen = [
                'Kedisiplinan',
                'Kerjasama Tim',
                'Kemampuan Teknis (Hard Skill)',
                'Etika & Sopan Santun',
                'Laporan Akhir'
            ];

            $row = 9;
            foreach ($komponen as $index => $item) {
                $sheet->setCellValue('A' . $row, $index + 1);
                $sheet->setCellValue('B' . $row, $item);
                $sheet->setCellValue('C' . $row, ''); // Kosongkan untuk diisi manual
                $row++;
            }

            // 5. Styling Tabel
            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ];
            $sheet->getStyle('A8:C' . ($row - 1))->applyFromArray($styleArray);
            $sheet->getColumnDimension('B')->setAutoSize(true);

            // 6. Proses Download
            $writer = new Xlsx($spreadsheet);
            $fileName = 'Format_Penilaian_' . str_replace(' ', '_', $pkl->siswa->NAMA_SISWA_TETAP) . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengunduh format: ' . $e->getMessage()
            ], 500);
        }
    }
}
