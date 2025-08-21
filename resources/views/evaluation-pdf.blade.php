<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Evaluation Export</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #aaa; padding: 6px; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Evaluation Data</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jadwal</th>
                <th>UMKM</th>
                <th>Instruktur</th>
                <th>Skor</th>
                <th>Komentar</th>
                <th>Tanggal Evaluasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($evaluations as $i => $evaluation)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $evaluation->schedule->nama_kegiatan ?? '-' }}</td>
                    <td>{{ $evaluation->umkm->nama_usaha ?? '-' }}</td>
                    <td>{{ $evaluation->schedule->instruktur->name ?? '-' }}</td>
                    <td>{{ $evaluation->skor ?? '-'}}</td>
                    <td>{{ $evaluation->komentar ?? '-' }}</td>
                    <td>
                        {{ $evaluation->tanggal_evaluasi 
                            ? \Carbon\Carbon::parse($evaluation->tanggal_evaluasi)->translatedFormat('d F Y') 
                            : '-' }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
