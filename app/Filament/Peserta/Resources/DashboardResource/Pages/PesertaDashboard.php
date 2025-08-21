<?php

namespace App\Filament\Peserta\Resources\DashboardResource\Pages;

use App\Filament\Peserta\Resources\DashboardResource;
use Filament\Resources\Pages\Page;
use App\Models\Schedule;
use App\Models\Progress;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class PesertaDashboard extends Page
{
    protected static ?string $navigationGroup = 'Panel Peserta';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $breadcrumb = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static string $resource = DashboardResource::class;
    
    protected static string $view = 'filament.peserta.resources.dashboard-resource.pages.peserta-dashboard';

    public function getViewData(): array
    {
        $user = Auth::user();

        return [
            // Hitung semua schedule dari progress yang dimiliki umkm milik user ini
            'totalSchedule' => Schedule::whereHas('umkms', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),

            // Hitung semua progress dari umkm milik user ini
            'totalProgress' => Progress::whereHas('umkm', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),

            // Hitung semua evaluation dari umkm milik user ini
            'totalEvaluation' => Evaluation::whereHas('umkm', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
        ];
    }
}
