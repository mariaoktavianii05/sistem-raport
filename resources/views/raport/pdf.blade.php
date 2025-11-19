<!DOCTYPE html>
<html>
<head>
    <title>Raport {{ $raport->siswa->nama }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { width: 80px; height: auto; float: left; margin-right: 15px; }
        .header h2, .header p { margin: 0; }
        .clearfix { clear: both; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: center; }
        th { background-color: #f0f0f0; }

        .info { margin-top: 10px; }
        .info p { margin: 2px 0; }

        .footer { margin-top: 40px; width: 100%; }
        .footer .sign { float: right; text-align: center; }
    </style>
</head>
<body>
<div style="text-align: center;">
    <h2 style="margin-bottom: 5px;">SMA Negeri 1 Torgamba</h2>
    <p style="margin-top: 0;">Jalan Mutiara Cikampak, Desa Aek Batu, Kecamatan Torgamba, Kabupaten Labuhanbatu Selatan</p>
    <p style="margin-top: 0;">Tahun Ajaran: {{ $raport->tahun_ajaran }} | Semester: {{ $raport->semester }}</p>
</div>
<div class="clearfix"></div>
    <div class="info">
        <p><strong>Nama Siswa:</strong> {{ $raport->siswa->nama }}</p>
        <p><strong>Kelas:</strong> {{ $raport->siswa->kelas->nama_kelas ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nilai Tugas</th>
                <th>Nilai UTS</th>
                <th>Nilai UAS</th>
                <th>Nilai Akhir</th>
                <th>Predikat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilaiRows as $index => $n)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>
                    <td>{{ $n->nilai_tugas }}</td>
                    <td>{{ $n->nilai_uts }}</td>
                    <td>{{ $n->nilai_uas }}</td>
                    <td>{{ round(($n->nilai_tugas + $n->nilai_uts + $n->nilai_uas)/3, 2) }}</td>
                    <td>
                        @php
                            $avg = ($n->nilai_tugas + $n->nilai_uts + $n->nilai_uas)/3;
                            if($avg >= 85) $predikat = 'A';
                            elseif($avg >= 70) $predikat = 'B';
                            elseif($avg >= 55) $predikat = 'C';
                            else $predikat = 'D';
                        @endphp
                        {{ $predikat }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Rata-rata Keseluruhan:</strong> {{ $rata ?? '-' }}</p>

    <div class="footer">
        <div class="sign">
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p><strong>Justin Bieber S.Pd., M.Pd</strong></p>
        </div>
    </div>
</body>
</html>
