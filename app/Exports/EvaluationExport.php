<?php

namespace App\Exports;

use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;


class EvaluationExport implements FromCollection, WithMapping, WithHeadings
{
    public function collection()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => Evaluation::with(['schedule.instruktur', 'umkm'])->get(),
            'instruktur' => Evaluation::whereHas('schedule', fn($q) =>
                $q->where('users_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            'peserta' => Evaluation::whereHas('umkm', fn($q) =>
                $q->where('user_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            default => collect(),
        };
    }

    public function map($evaluation): array
    {
        return [
            $evaluation->schedule->nama_kegiatan ?? '-',
            $evaluation->umkm->nama_usaha ?? '-',
            $evaluation->schedule->instruktur->name ?? '-',
            $evaluation->skor ?? '-',
            $evaluation->komentar ?? '-',
            $evaluation->tanggal_evaluasi
            ? \Carbon\Carbon::parse($evaluation->tanggal_evaluasi)->format('d-m-Y')
            : '-',
        ];
    }

    public function headings(): array
    {
        return [
            'Jadwal',
            'UMKM',
            'Instruktur',
            'Skor',
            'Komentar',
            'Tanggal Evaluasi',
        ];
    }
}
