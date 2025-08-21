<?php

namespace App\Exports;

use App\Models\Attendances;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class AttendancesPdfExport
{
    public static function export()
    {
        $user = Auth::user();

        $attendances = match ($user->role) {
            'admin' => Attendances::with(['schedule.instruktur', 'umkm'])->get(),
            'instruktur' => Attendances::whereHas('schedule', fn($q) =>
                $q->where('users_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            'peserta' => Attendances::whereHas('umkm', fn($q) =>
                $q->where('user_id', $user->id)
            )->with(['schedule.instruktur', 'umkm'])->get(),
            default => collect(),
        };

        $pdf = Pdf::loadView('attendances-pdf', compact('attendances'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('attendances.pdf');
    }
}

