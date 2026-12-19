<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 11px; color: #1a1a1a; padding: 20px; }
        h1 { font-size: 15px; font-weight: bold; margin-bottom: 4px; }
        .meta { font-size: 10px; color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3a5f; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; background: #d1fae5; color: #065f46; }
        .footer { margin-top: 14px; font-size: 9px; color: #888; text-align: right; }
    </style>
</head>
<body>
    <h1>Rekap Lesson Plan Mingguan Terverifikasi</h1>
    <div class="meta">
        Mapel: {{ $filterMapel }} &nbsp;|&nbsp; Digenerate: {{ $generatedAt }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:30px">No</th>
                <th>Guru</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
                <th>Materi</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Validator</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lessonPlans as $i => $lp)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $lp['nama_guru'] ?? '-' }}</td>
                <td>{{ $lp['nama_mapel'] ?? $lp['kode_mapel'] ?? '-' }}</td>
                <td>{{ $lp['kode_kelas'] ?? '-' }}</td>
                <td>{{ $lp['materi_pelajaran'] ?? '-' }}</td>
                <td>{{ $lp['tgl_mulai_lesson_plan'] ? \Carbon\Carbon::parse($lp['tgl_mulai_lesson_plan'])->format('d/m/Y') : '-' }}</td>
                <td>{{ $lp['tgl_selesai_lesson_plan'] ? \Carbon\Carbon::parse($lp['tgl_selesai_lesson_plan'])->format('d/m/Y') : '-' }}</td>
                <td><span class="badge">{{ $lp['status_lesson_plan'] }}</span></td>
                <td>{{ $lp['nama_validator'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center; padding:16px; color:#888;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total: {{ count($lessonPlans) }} lesson plan</div>
</body>
</html>
