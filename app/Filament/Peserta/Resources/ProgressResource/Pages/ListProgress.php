<?php

namespace App\Filament\Peserta\Resources\ProgressResource\Pages;

use App\Filament\Peserta\Resources\ProgressResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProgress extends ListRecords
{
    protected static string $resource = ProgressResource::class;

    protected function canCreate(): bool
    {
        return false; 
    }
}
