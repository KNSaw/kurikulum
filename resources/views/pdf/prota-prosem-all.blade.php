<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Program Tahunan & Program Semester - Semua Mata Pelajaran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 14pt;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 12pt;
            margin-bottom: 5px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .info-table td:first-child {
            width: 120px;
            font-weight: bold;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9pt;
        }
        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px 4px;
            vertical-align: top;
        }
        table.data th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature div {
            text-align: center;
            width: 200px;
        }
        .signature .line {
            margin-top: 40px;
            border-top: 1px solid #000;
            width: 100%;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PROGRAM TAHUNAN (PROTA) DAN PROGRAM SEMESTER (PROSEM)</h1>
        <h2>SEMUA MATA PELAJARAN</h2>
        <p>SISTEM INFORMASI MANAJEMEN KURIKULUM</p>
        <p>SMK Bopkri 2</p>
    </div>

    <table class="info-table">
        @if($tahunAjaran)
        <tr>
            <td>Tahun Ajaran:</td>
            <td><strong>{{ $tahunAjaran->TA }} - {{ $tahunAjaran->SEMESTER }}</strong></td>
        </tr>
        @endif
        <tr>
            <td>Tanggal Cetak:</td>
            <td><strong>{{ $generatedAt }}</strong></td>
        </tr>
        <tr>
            <td>Guru:</td>
            <td><strong>{{ $guruName }}</strong></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="60">Kode</th>
                <th width="100">Mata Pelajaran</th>
                <th>Pokok Materi</th>
                <th width="40">JP</th>
                <th width="70">TA</th>
                <th width="70">Semester</th>
                <th width="80">Bulan</th>
                <th width="50">Minggu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item['kode_mapel'] }}</td>
                <td>{{ $item['nama_mapel'] ?? '-' }}</td>
                <td>{{ $item['pokok_materi'] }}</td>
                <td class="text-center">{{ $item['alokasi_jp'] }}</td>
                <td class="text-center">{{ $item['tahun_ajaran'] ?? $item['alokasi_ta'] }}</td>
                <td class="text-center">{{ $item['alokasi_semester'] }}</td>
                <td class="text-center">{{ $item['alokasi_bulan'] }}</td>
                <td class="text-center">{{ $item['alokasi_minggu'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>
            <p>Mengetahui,<br>Kepala Sekolah</p>
            <div class="line"></div>
            <p><strong>(_____________________)</strong></p>
        </div>
        <div>
            <p>Guru,</p>
            <div class="line"></div>
            <p><strong>{{ $guruName }}</strong></p>
        </div>
    </div>
</body>
</html>