<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Export</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #aaa; padding: 6px; }
        th { background-color: #f3f4f6; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Attendance Data</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jadwal</th>
                <th>Instruktur</th>
                <th>UMKM</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($attendances as $i => $attendance)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $attendance->schedule->nama_kegiatan ?? '-' }}</td>
                    <td>{{ $attendance->schedule->instruktur->name ?? '-' }}</td>
                    <td>{{ $attendance->umkm->nama_usaha ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $attendance->status)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" align="center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
