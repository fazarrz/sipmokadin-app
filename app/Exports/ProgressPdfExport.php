<?php

namespace App\Exports;

use App\Models\Progress;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ProgressPdfExport
{
    public static function export()
    {
        $user = Auth::user();

        $progresses = match ($user->role) {
            'admin' => Progress::with(['umkm', 'schedule.instruktur'])->get(),

            'instruktur' => Progress::whereHas('schedule', fn ($q) =>
                $q->where('users_id', $user->id)
            )->with(['umkm', 'schedule.instruktur'])->get(),

            'peserta' => Progress::whereHas('umkm', fn ($q) =>
                $q->where('user_id', $user->id)
            )->with(['umkm', 'schedule.instruktur'])->get(),

            default => collect(),
        };

        $pdf = Pdf::loadView('progress-pdf', [
            'progresses' => $progresses,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('progress.pdf');
    }
}
