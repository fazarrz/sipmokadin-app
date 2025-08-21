<?php

namespace App\Filament\Instruktur\Resources\DashboardResource\Pages;

use App\Filament\Instruktur\Resources\DashboardResource;
use Filament\Resources\Pages\Page; // ✅ pakai Pages dari Resources
use App\Models\Schedule;
use App\Models\Progress;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class InstrukturDashboard extends Page
{
    protected static ?string $navigationGroup = 'Panel Instruktur';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $breadcrumb = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static string $resource = DashboardResource::class;
    
    protected static string $view = 'filament.instruktur.resources.dashboard-resource.pages.instruktur-dashboard';

    public function getViewData(): array
    {
        $user = Auth::user();

        return [
            'totalSchedule' => Schedule::where('users_id', $user->id)->count(),
            'totalProgress' => Progress::whereHas('schedule', fn ($q) => $q->where('users_id', $user->id))->count(),
            'totalEvaluation' => Evaluation::whereHas('schedule', fn ($q) => $q->where('users_id', $user->id))->count(),
        ];
    }
}
