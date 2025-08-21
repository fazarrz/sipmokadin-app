<?php

namespace App\Exports;

use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class GreedySchedulesPdfExport
{
    public function export()
    {
        $role = Auth::user()->role;

        $schedules = Schedule::query()
            ->when($role === 'instruktur', fn ($q) =>
                $q->where('users_id', Auth::id())
            )
            ->when($role === 'peserta', fn ($q) =>
                $q->whereHas('umkms', fn ($r) =>
                    $r->where('user_id', Auth::id())
                )
            )
            ->where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $lastEnd = null;
        foreach ($schedules as $item) {
            $start = strtotime($item->jam_mulai);
            $end = strtotime($item->jam_selesai);
            $item->is_selected = false;
            if (!$lastEnd || $start >= $lastEnd) {
                $item->is_selected = true;
                $lastEnd = $end;
            }
        }

        $data = $schedules->sortByDesc('is_selected')->values();

        $pdf = Pdf::loadView('greedy-pdf', [
            'hasil' => $data
        ]);

        return $pdf->download('greedy_schedule.pdf');
    }
}

