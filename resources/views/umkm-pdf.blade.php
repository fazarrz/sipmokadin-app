<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UMKM Export</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f3f3f3;
        }
        h2 {
            text-align: center;
            margin: 0;
        }
    </style>
</head>
<body>
    <h2>Data UMKM</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Usaha</th>
                <th>Kategori</th>
                <th>Pemlik</th>
                <th>Alamat</th>
                <th>Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($umkms as $i => $umkm)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $umkm->nama_usaha }}</td>
                    <td>{{ $umkm->kategori }}</td>
                    <td>{{ $umkm->pemilik }}</td>
                    <td>{{ $umkm->alamat }}</td>
                    <td>{{ $umkm->telepon }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
