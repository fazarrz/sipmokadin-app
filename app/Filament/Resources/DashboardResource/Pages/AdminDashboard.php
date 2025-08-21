<?php

namespace App\Filament\Resources\DashboardResource\Pages;

use App\Filament\Resources\DashboardResource;
use Filament\Resources\Pages\Page;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Umkm;
use Carbon\Carbon;

class AdminDashboard extends Page
{
    protected static ?string $navigationGroup = 'Panel Admin';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $resource = DashboardResource::class;

    protected static string $view = 'filament.resources.dashboard-resource.pages.admin-dashboard';

    // Data untuk dashboard
    public $totalSchedules;
    public $totalUsers;
    public $totalUmkms;
    public $scheduleStatusData;
    public $umkmPerMonth;

    public function mount()
    {
        $this->totalSchedules = Schedule::count();
        $this->totalUsers     = User::count();
        $this->totalUmkms     = Umkm::count();

        // Data pie chart: status jadwal
        $this->scheduleStatusData = [
            'terjadwal' => Schedule::where('status', 'terjadwal')->count(),
            'selesai'   => Schedule::where('status', 'selesai')->count(),
            'batal'     => Schedule::where('status', 'batal')->count(),
        ];

        // Data line chart: jumlah UMKM per bulan
        $this->umkmPerMonth = collect(range(1, 12))->mapWithKeys(function($m) {
            $count = Umkm::whereMonth('created_at', $m)->count();
            $monthName = Carbon::create()->month($m)->translatedFormat('F');
            return [$monthName => $count];
        })->toArray();
    }

    public function getTitle(): string
    {
        return 'Dashboard';
    }
}
