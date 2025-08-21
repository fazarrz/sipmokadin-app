<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Progress Export</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 6px;
        }
        th {
            background-color: #f3f4f6;
        }
    </style>
</head>
<body>
    <h2>Progress Data</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>UMKM</th>
                <th>Kegiatan</th>
                <th>Instruktur</th>
                <th>Tanggal Progress</th>
                <th>Progress (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($progresses as $i => $progress)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $progress->umkm->nama_usaha ?? '-' }}</td>
                    <td>{{ $progress->schedule->nama_kegiatan ?? '-' }}</td>
                    <td>{{ $progress->schedule->instruktur->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($progress->progress_date)->translatedFormat('d F Y') }}</td>
                    <td>{{ $progress->progress ?? 0 }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
