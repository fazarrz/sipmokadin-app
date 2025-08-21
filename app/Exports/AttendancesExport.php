<?php

namespace App\Exports;

use App\Models\Attendances;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendancesExport implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => Attendances::with(['schedule.instruktur', 'umkm'])->get(),
            'instruktur' => Attendances::whereHas('schedule', fn($q) =>
                $q->where('users_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            'peserta' => Attendances::whereHas('umkm', fn($q) =>
                $q->where('user_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            default => collect(),
        };
    }

    public function map($attendance): array
    {
        return [
            $attendance->schedule->nama_kegiatan ?? '-',
            $attendance->schedule->instruktur->name ?? '-',
            $attendance->umkm->nama_usaha ?? '-',
            ucfirst(str_replace('_', ' ', $attendance->status)),
        ];
    }

    public function headings(): array
    {
        return ['Jadwal', 'Instruktur', 'UMKM', 'Status'];
    }
}
