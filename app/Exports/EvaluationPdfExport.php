<?php

namespace App\Exports;

use App\Models\Evaluation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class EvaluationPdfExport
{
    public static function export()
    {
        $user = Auth::user();

        $evaluations = match ($user->role) {
            'admin' => Evaluation::with(['schedule.instruktur', 'umkm'])->get(),
            'instruktur' => Evaluation::whereHas('schedule', fn($q) =>
                $q->where('users_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            'peserta' => Evaluation::whereHas('umkm', fn($q) =>
                $q->where('user_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            default => collect(),
        };

        $pdf = Pdf::loadView('evaluation-pdf', compact('evaluations'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('evaluations.pdf');
    }
}
