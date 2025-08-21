<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use App\Filament\Resources\DashboardResource\Pages;

class DashboardResource extends Resource
{
    protected static ?string $model = null;
    protected static ?string $navigationLabel = null; 
    protected static ?string $navigationIcon = null;
    protected static bool $shouldRegisterNavigation = false;



    public static function getPages(): array
    {
        return [
            'index' => Pages\AdminDashboard::route('/'), 
        ];
    }
}
