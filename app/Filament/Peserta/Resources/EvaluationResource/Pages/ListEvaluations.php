<?php

namespace App\Filament\Peserta\Resources\EvaluationResource\Pages;

use App\Filament\Peserta\Resources\EvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvaluations extends ListRecords
{
    protected static string $resource = EvaluationResource::class;

    protected function canCreate(): bool
    {
        return false; 
    }
}
