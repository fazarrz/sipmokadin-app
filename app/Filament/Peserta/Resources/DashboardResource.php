<?php

namespace App\Filament\Peserta\Resources;


use Filament\Resources\Resource;
use App\Filament\Peserta\Resources\DashboardResource\Pages;


class DashboardResource extends Resource
{
    protected static ?string $model = null;
    protected static ?string $navigationLabel = null; 
    protected static ?string $navigationIcon = null;
    protected static bool $shouldRegisterNavigation = false;

    public static function getPages(): array
    {
        return [
            'index' => Pages\PesertaDashboard::route('/'), 
        ];
    }
}
