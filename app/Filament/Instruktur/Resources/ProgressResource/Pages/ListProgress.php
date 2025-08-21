<?php

namespace App\Filament\Instruktur\Resources\ProgressResource\Pages;

use App\Filament\Instruktur\Resources\ProgressResource;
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
