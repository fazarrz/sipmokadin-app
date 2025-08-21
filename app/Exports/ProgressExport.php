<?php

namespace App\Exports;

use App\Models\Progress;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class ProgressExport implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return Progress::with(['umkm', 'schedule.instruktur'])->get();
        }

        if ($user->role === 'instruktur') {
            return Progress::whereHas('schedule', fn ($q) =>
                $q->where('users_id', $user->id)
            )->with(['umkm', 'schedule.instruktur'])->get();
        }

        if ($user->role === 'peserta') {
            return Progress::whereHas('umkm', fn ($q) =>
                $q->where('user_id', $user->id)
            )->with(['umkm', 'schedule.instruktur'])->get();
        }

        return collect(); // default fallback
    }

    public function map($progress): array
    {
        static $no = 1;

        return [
            $no++,
            $progress->umkm->nama_usaha ?? '-',
            $progress->schedule->nama_kegiatan ?? '-',
            $progress->schedule->instruktur->name ?? '-',
            Carbon::parse($progress->progress_date)->translatedFormat('d F Y'),
            ($progress->progress ?? 0) . '%',
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'UMKM',
            'Kegiatan',
            'Instruktur',
            'Tanggal Progress',
            'Progress (%)',
        ];
    }
}
