<?php

namespace App\Filament\Peserta\Resources\AttendancesResource\Pages;

use App\Filament\Peserta\Resources\AttendancesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendancesResource::class;

    protected function canCreate(): bool
    {
        return false; 
    }
}
