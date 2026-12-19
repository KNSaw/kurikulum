<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Kurikulum Aktif</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="12"><strong>Data Kurikulum Aktif</strong></td>
        </tr>
        <tr>
            <td colspan="12">Tanggal export: {{ $generatedAt }}</td>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Kurikulum</th>
            <th>No SK Penetapan</th>
            <th>Status</th>
            <th>Tingkat</th>
            <th>Program Keahlian</th>
            <th>Konsentrasi Keahlian</th>
            <th>Kategori</th>
            <th>Kode Mapel</th>
            <th>Nama Mata Pelajaran</th>
            <th>JP</th>
            <th>Total JP</th>
        </tr>
        @foreach ($rows as $index => $row)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $row->NAMA_KURIKULUM }}</td>
                <td>{{ $row->NO_SK_PENETAPAN }}</td>
                <td>{{ $row->STATUS_KURIKULUM }}</td>
                <td>{{ $row->SEMESTER_MAPEL ?? '-' }}</td>
                <td>{{ $row->NAMA_PROG_KEAHLIAN ?? '-' }}</td>
                <td>{{ $row->NAMA_KONSENTRASI_KEAHLIAN ?? '-' }}</td>
                <td>{{ $row->KATEGORI_KEJURUAN ?? '-' }}</td>
                <td>{{ $row->KODE_MAPEL ?? '-' }}</td>
                <td>{{ $row->NAMA_MAPEL ?? '-' }}</td>
                <td class="text-center">{{ $row->JP ?? '-' }}</td>
                <td class="text-center">{{ $row->TOTAL_JP ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
