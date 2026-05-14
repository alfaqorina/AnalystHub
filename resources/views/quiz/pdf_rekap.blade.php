<!DOCTYPE html>
<html>
<head>
    <title>Rekap Nilai Siswa</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>
    <h2>REKAP NILAI PRE-TEST & POST-TEST</h2>
    <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Pre-Test</th>
                <th>Post-Test</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapNilai as $key => $siswa)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->pre_test }}</td>
                <td>{{ $siswa->post_test }}</td>
                <td>
                    @if($siswa->post_test > $siswa->pre_test)
                        Meningkat
                    @elseif($siswa->post_test < $siswa->pre_test)
                        Menurun
                    @else
                        Tetap
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak otomatis oleh Sistem Quiz</p>
    </div>
</body>
</html>