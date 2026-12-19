<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 11px; color: #1a1a1a; padding: 20px; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        h2 { font-size: 12px; margin-bottom: 12px; font-weight: normal; }
        .meta { font-size: 10px; color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3a5f; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #d1d5db; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .footer { margin-top: 14px; font-size: 9px; color: #888; text-align: right; }
    </style>
</head>
<body>
    <h1>Rapor Kelas per Semester</h1>
    <h2>SMK BOPKRI 2 Yogyakarta</h2>

    <div class="meta">
        Kelas: {{ $kelas['kode_kelas'] ?? '-' }}
        &nbsp;|&nbsp; Tahun Ajaran: {{ $tahunAjaran['ta'] ?? '-' }}
        &nbsp;|&nbsp; Semester: {{ $tahunAjaran['semester'] ?? '-' }}
        &nbsp;|&nbsp; Digenerate: {{ $generatedAt }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th style="width: 80px;">Jml Mapel</th>
                <th style="width: 90px;">Rata-rata</th>
                <th style="width: 110px;">Finalisasi</th>
                <th>Catatan Wali Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['nisn'] ?? '-' }}</td>
                    <td>{{ $row['nama_siswa'] ?? '-' }}</td>
                    <td>{{ $row['jumlah_mapel'] ?? 0 }}</td>
                    <td>{{ $row['rata_rata_rapor'] ?? 0 }}</td>
                    <td>{{ $row['status_finalisasi'] ?? 'draft' }}</td>
                    <td>{{ $row['catatan_wali_kelas'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 16px; color: #888;">Tidak ada data rapor</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total siswa: {{ count($rekap) }}</div>
</body>
</html>
