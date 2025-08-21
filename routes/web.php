<?php

use Illuminate\Support\Facades\Route;
use App\Exports\GreedySchedulesExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GreedySchedulesPdfExport;
use App\Exports\ProgressExport;
use App\Exports\UmkmExport;
use App\Models\Umkm;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AttendancesPdfExport;
use App\Exports\AttendancesExport;
use App\Exports\EvaluationExport;
use App\Exports\EvaluationPdfExport;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greedy-export', function () {
    return Excel::download(new GreedySchedulesExport, 'jadwal-greedy.xlsx');
})->name('greedy.export.excel');

Route::get('/greedy-export/pdf', function () {
    return (new GreedySchedulesPdfExport())->export();
})->name('greedy.export.pdf');

Route::get('/export/umkm/excel', function () {
    return Excel::download(new UmkmExport, 'umkm.xlsx');
})->name('umkm.export.excel');

Route::get('/export/umkm/pdf', function () {
    $umkms = Umkm::all();
    $pdf = Pdf::loadView('umkm-pdf', compact('umkms'))->setPaper('a4', 'landscape');
    return $pdf->download('umkm.pdf');
})->name('umkm.export.pdf');

Route::get('/export/progress/excel', function () {
    return Excel::download(new \App\Exports\ProgressExport, 'progress.xlsx');
})->name('progress.export.excel');

Route::get('/export/progress/pdf', function () {
    return (new \App\Exports\ProgressPdfExport())->export();
})->name('progress.export.pdf');

Route::get('/export/attendances/excel', function () {
    return Excel::download(new AttendancesExport, 'attendances.xlsx');
})->name('attendances.export.excel');
Route::get('/export/attendances/pdf', function () {
    return (new AttendancesPdfExport())->export();
})->name('attendances.export.pdf');

Route::get('/export/evaluations/excel', function () {
    return Excel::download(new EvaluationExport, 'evaluations.xlsx');
})->name('evaluations.export.excel');

Route::get('/export/evaluations/pdf', [EvaluationPdfExport::class, 'export'])
    ->name('evaluations.export.pdf');

