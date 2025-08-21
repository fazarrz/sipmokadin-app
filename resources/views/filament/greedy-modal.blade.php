<div class="table-container">
    @if (count($hasil))
        <div class="responsive-table">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Activity Name</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->nama_kegiatan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $item->jam_mulai }}</td>
                            <td>{{ $item->jam_selesai }}</td>
                            <td>{{ $item->lokasi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="export-btn">
            <a href="{{ route('greedy.export.excel') }}" class="btn-excel">
                Export To Excel
            </a>
            <a href="{{ route('greedy.export.pdf') }}" class="btn-pdf" target="_blank">
                Export To PDF
            </a>

        </div>
    @else
        <p class="empty-text">Tidak ada jadwal yang bisa dioptimalkan.</p>
    @endif
</div>

<style>
/* Container responsive */
.table-container {
    width: 100%;
    padding: 1rem;
    box-sizing: border-box;
    font-family: sans-serif;
}

/* Buat scroll di mobile */
.responsive-table {
    overflow-x: auto;
}

/* Tabel style ala Filament */
.custom-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.custom-table th, 
.custom-table td {
    border: 1px solid #e5e7eb; /* abu soft */
    padding: 0.5rem 1rem;
    text-align: left;
}

.custom-table thead {
    background-color: #f3f4f6; /* abu muda ala filament */
    color: #374151; /* teks gelap */
    font-weight: 600;
}

.custom-table tbody tr:hover {
    background-color: #f9fafb; /* hover subtle */
}

/* Tombol export */
.export-btn {
    margin-top: 1rem;
}

.btn-excel {
    display: inline-block;
    padding: 0.5rem 1.2rem;
    background-color: #16a34a; /* hijau ala filament */
    color: white;
    font-weight: 500;
    border-radius: 0.5rem;
    text-decoration: none;
    transition: background-color 0.2s;
}

.btn-excel:hover {
    background-color: #15803d; /* lebih gelap saat hover */
}

/* Pesan kosong */
.empty-text {
    color: #6b7280; /* abu sedang */
    font-style: italic;
}

.btn-pdf {
    display: inline-block;
    padding: 0.5rem 1.2rem;
    background-color: #dc2626; /* merah */
    color: white;
    font-weight: 500;
    border-radius: 0.5rem;
    text-decoration: none;
    margin-left: 0.5rem;
    transition: background-color 0.2s;
}

.btn-pdf:hover {
    background-color: #b91c1c; /* lebih gelap saat hover */
}

</style>
