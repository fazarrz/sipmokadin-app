<?php

namespace App\Exports;

use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class GreedySchedulesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct()
    {
        Carbon::setLocale('id'); // nama bulan Indonesia
    }

    public function collection()
    {
        $role = Auth::user()->role;

        if ($role === 'instruktur') {
            $userId = Auth::id();
            $schedules = Schedule::where('users_id', $userId)
                ->where('status', 'terjadwal')
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get();
        } elseif ($role === 'peserta') {
            $userId = Auth::id();
            $schedules = Schedule::whereHas('umkms', fn($q) =>
                $q->where('user_id', $userId)
            )
            ->where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();
        } else {
            // Admin: ambil semua jadwal
            $schedules = Schedule::where('status', 'terjadwal')
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get();
        }

        // Algoritma greedy untuk prioritas
        $lastEnd = null;
        foreach ($schedules as $sch) {
            $start = strtotime($sch->jam_mulai);
            $end   = strtotime($sch->jam_selesai);

            $sch->is_selected = false; // default tidak diprioritaskan
            if (!$lastEnd || $start >= $lastEnd) {
                $sch->is_selected = true; // prioritas greedy
                $lastEnd = $end;
            }
        }

        // Urutkan prioritas di atas, sisanya tetap urut tanggal/jam
        $result = $schedules->sortByDesc('is_selected')->values();

        return $result;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kegiatan',
            'Tanggal',
            'Jam Mulai',
            'Jam Selesai',
            'Lokasi',
            'Prioritas',
        ];
    }

    public function map($schedule): array
    {
        static $no = 1;

        $tanggalFormatted = Carbon::parse($schedule->tanggal)
            ->translatedFormat('d F Y');

        return [
            $no++,
            $schedule->nama_kegiatan,
            $tanggalFormatted,
            $schedule->jam_mulai,
            $schedule->jam_selesai,
            $schedule->lokasi,
            $schedule->is_selected ? 'Prioritas' : '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Styling header
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => 'E5E7EB'],
                ],
            ],
        ]);

        // Auto width kolom
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Optional: highlight baris prioritas hijau muda
        $highestRow = $sheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            if ($sheet->getCell("G$row")->getValue() === 'Prioritas') {
                $sheet->getStyle("A$row:G$row")->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D1FAE5'], // hijau muda
                    ],
                ]);
            }
        }

        return $sheet;
    }
}
