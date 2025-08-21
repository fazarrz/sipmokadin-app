<?php

namespace App\Filament\Peserta\Resources\ProgressResource\Pages;

use App\Filament\Peserta\Resources\ProgressResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProgress extends EditRecord
{
    protected static string $resource = ProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
