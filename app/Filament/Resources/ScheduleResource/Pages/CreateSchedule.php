<?php

namespace App\Filament\Resources\ScheduleResource\Pages;

use App\Filament\Resources\ScheduleResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Progress;
use App\Models\Evaluation;
use App\Models\Attendances;

class CreateSchedule extends CreateRecord
{
    protected static string $resource = ScheduleResource::class;
    protected static ?string $title = 'Create Schedule';

    protected function afterCreate(): void
    {

        $scheduleDate = $this->record->tanggal;
        // Ambil UMKM yang dipilih
        $umkmIds = $this->record->umkms()->pluck('umkm_id');

        foreach ($umkmIds as $umkmId) {
            // Insert progress kosong
            Progress::create([
                'schedule_id'   => $this->record->id,
                'umkm_id'       => $umkmId,
                'progress'      => null,
                'progress_date' => $scheduleDate,
            ]);

            // Insert evaluation kosong
            Evaluation::create([
                'schedule_id'       => $this->record->id,
                'umkm_id'           => $umkmId,
                'skor'              => 0,
                'komentar'          => "Belum ada evaluasi",
                'tanggal_evaluasi'  => null,
            ]);

            // Insert attendance dengan status tidak hadir
            Attendances::create([
                'schedule_id' => $this->record->id,
                'umkm_id'     => $umkmId,
                'status'      => 'tidak_hadir', // default status
            ]);
        }
    }
}
