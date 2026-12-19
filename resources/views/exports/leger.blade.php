<table>
    <thead>
        <tr>
            <th colspan="{{ count((array)$data->mata_pelajaran) + 2 }}" style="text-align: center; font-weight: bold;">
                LEGER NILAI SISWA - {{ $data->kelas }}
            </th>
        </tr>
        <tr>
            <th style="background-color: #cccccc; font-weight: bold; border: 1px solid #000000;">No</th>
            <th style="background-color: #cccccc; font-weight: bold; border: 1px solid #000000; width: 200px;">Nama Siswa</th>
            @foreach($data->mata_pelajaran as $mapel)
                <th style="background-color: #cccccc; font-weight: bold; border: 1px solid #000000; text-align: center;">
                    {{ $mapel }}
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($data->rekap as $index => $row)
            <tr>
                <td style="border: 1px solid #000000; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #000000;">{{ $row->nama_siswa }}</td>
                @foreach($data->mata_pelajaran as $kode_mapel => $nama_mapel)
                    <td style="border: 1px solid #000000; text-align: center;">
                        {{ $row->nilai_mapel->$kode_mapel ?? '-' }}
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>