<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Umkm;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $user = $this->record;

        if ($user->role === 'peserta') {
            Umkm::where('user_id', $user->id)
                ->update([
                    'pemilik' => $user->name, // update pemilik agar sinkron
                ]);
        }
    }
}
