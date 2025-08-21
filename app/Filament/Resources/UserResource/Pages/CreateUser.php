<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Umkm;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected static ?string $title = 'Create Users';
    
    
    protected function afterCreate(): void
    {
        $user = $this->record;

        if ($user->role === 'peserta') {
            Umkm::create([
                'user_id'   => $user->id,
                'nama_usaha' => null,
                'kategori'  => 'Lainnya',
                'pemilik'   => $user->name,
                'alamat'    => null,
                'telepon'   => null,
                'deskripsi' => null,
            ]);
        }
    }
}
