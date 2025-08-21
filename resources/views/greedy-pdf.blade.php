<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Greedy Schedule PDF</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }
        table thead {
            background-color: #f3f4f6;
        }
        .prioritas {
            background-color: #d1fae5; /* hijau muda */
        }
    </style>
</head>
<body>
    <h2>Jadwal Terpilih (Greedy)</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hasil as $i => $item)
                <tr class="{{ $item->is_selected ? 'prioritas' : '' }}">
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ $item->jam_mulai }}</td>
                    <td>{{ $item->jam_selesai }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->is_selected ? 'Prioritas' : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
