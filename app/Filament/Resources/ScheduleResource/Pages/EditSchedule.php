<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use Filament\Resources\Pages\EditRecord;
use App\Models\Progress;
use App\Models\Evaluation;
use App\Models\Attendances;

class EditSchedule extends EditRecord
{
    protected static string $resource = ScheduleResource::class;

    private array $umkmLama = [];

    protected function beforeSave(): void
    {
        $this->umkmLama = $this->record->umkms()->pluck('umkm_id')->toArray();
    }

    protected function afterSave(): void
    {
        $schedule = $this->record;
        $umkmBaru = $this->data['umkms'] ?? [];
        $umkmLama = $this->umkmLama;

        // Tambah UMKM baru
        $umkmTambahan = array_diff($umkmBaru, $umkmLama);
        foreach ($umkmTambahan as $umkmId) {
            Progress::create([
                'schedule_id'   => $schedule->id,
                'umkm_id'       => $umkmId,
                'progress'      => null,
                'progress_date' => null,
            ]);

            Evaluation::create([
                'schedule_id'      => $schedule->id,
                'umkm_id'          => $umkmId,
                'skor'             => 0,
                'komentar'         => "Belum ada evaluasi",
                'tanggal_evaluasi' => null,
            ]);

            Attendances::create([
                'schedule_id' => $schedule->id,
                'umkm_id'     => $umkmId,
                'status'      => 'tidak_hadir',
            ]);
        }

        // Hapus UMKM yang dikeluarkan
        $umkmDihapus = array_diff($umkmLama, $umkmBaru);
        if (!empty($umkmDihapus)) {
            Progress::where('schedule_id', $schedule->id)
                ->whereIn('umkm_id', $umkmDihapus)
                ->delete();

            Evaluation::where('schedule_id', $schedule->id)
                ->whereIn('umkm_id', $umkmDihapus)
                ->delete();

            Attendances::where('schedule_id', $schedule->id)
                ->whereIn('umkm_id', $umkmDihapus)
                ->delete();
        }

        // Sinkronisasi pivot
        $schedule->umkms()->sync($umkmBaru);
    }
}
