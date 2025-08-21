<?php

namespace App\Filament\Instruktur\Resources\AttendancesResource\Pages;

use App\Filament\Instruktur\Resources\AttendancesResource;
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
