<?php

namespace App\Filament\Instruktur\Resources\ScheduleResource\Pages;

use App\Filament\Instruktur\Resources\ScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSchedules extends ListRecords
{
    protected static string $resource = ScheduleResource::class;

    protected function canCreate(): bool
    {
        return false; 
    }
}
