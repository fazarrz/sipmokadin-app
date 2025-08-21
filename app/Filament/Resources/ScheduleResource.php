<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use App\Exports\GreedySchedulesExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Schedules';
    protected static ?string $pluralLabel = 'Schedules';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_kegiatan')
                    ->label('Activity Name')
                    ->required(),

                DatePicker::make('tanggal')
                    ->label('Date')
                    ->required(),

                TimePicker::make('jam_mulai')
                    ->label('Start Time')
                    ->required(),

                TimePicker::make('jam_selesai')
                    ->label('End Time')
                    ->required()
                    ->rules(function ($get) {
                        $tanggal = $get('tanggal');
                        $jam_mulai = $get('jam_mulai');
                        $jam_selesai = $get('jam_selesai');

                        return [
                            function ($attribute, $value, $fail) use ($tanggal, $jam_mulai, $jam_selesai) {
                                if ($tanggal && $jam_mulai && $jam_selesai) {

                                    // Tambahkan detik :00 jika hanya HH:MM
                                    $jam_mulai_input = strlen($jam_mulai) === 5 ? $jam_mulai . ':00' : $jam_mulai;
                                    $jam_selesai_input = strlen($jam_selesai) === 5 ? $jam_selesai . ':00' : $jam_selesai;

                                    $jam_mulai_dt = Carbon::createFromFormat('H:i:s', $jam_mulai_input);
                                    $jam_selesai_dt = Carbon::createFromFormat('H:i:s', $jam_selesai_input);

                                    $conflict = Schedule::where('tanggal', $tanggal)
                                        ->get()
                                        ->filter(function ($j) use ($jam_mulai_dt, $jam_selesai_dt) {
                                            $start = Carbon::createFromFormat('H:i:s', $j->jam_mulai);
                                            $end = Carbon::createFromFormat('H:i:s', $j->jam_selesai);

                                            return ($jam_mulai_dt < $end) && ($jam_selesai_dt > $start);
                                        })
                                        ->isNotEmpty();

                                    if ($conflict) {
                                        $fail('This schedule conflicts with another existing schedule!');
                                    }
                                }
                            },
                        ];
                    }),

                TextInput::make('lokasi')
                    ->label('Location')
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai'    => 'Selesai',
                        'batal'      => 'Batal',
                    ])
                    ->default('terjadwal')
                    ->required(),

                Select::make('users_id')
                    ->label('Instructor')
                    ->relationship('instruktur', 'name')
                    ->searchable()
                    ->required(),

                Select::make('umkms')
                    ->label('UMKM List')
                    ->multiple()
                    ->relationship('umkms', 'nama_usaha')
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->rowIndex() 
                    ->label('No')
                    ->alignCenter(),

                TextColumn::make('nama_kegiatan')
                    ->label('Activity Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tanggal')
                    ->label('Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('jam_mulai')
                    ->label('Start Time')
                    ->sortable(),

                TextColumn::make('jam_selesai')
                    ->label('End Time')
                    ->sortable(),

                TextColumn::make('lokasi')
                    ->label('Location')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->colors([
                        'primary' => 'terjadwal',
                        'success' => 'selesai',
                        'danger'  => 'batal',
                    ]),

                TextColumn::make('instruktur.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai'    => 'Selesai',
                        'batal'      => 'Batal',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('View'),
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()->label('Delete'),
            ])
            ->actionsColumnLabel('Actions')
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Delete Selected'),
            ])
            ->headerActions([
                Action::make('greedy')
                    ->label('Schedule By Greedy')
                    ->icon('heroicon-o-light-bulb')
                    ->modalHeading('Schedule Optimization Results (Greedy)')
                    ->modalSubmitAction(false)
                    ->modalContent(function () {
                        $jadwal = Schedule::where('status', 'terjadwal')
                            ->orderBy('tanggal')
                            ->orderBy('jam_mulai')
                            ->get();

                        $hasil = [];
                        $last_end = null;

                        foreach ($jadwal as $j) {
                            $start = Carbon::createFromFormat('H:i:s', $j->jam_mulai);
                            $end   = Carbon::createFromFormat('H:i:s', $j->jam_selesai);

                            $j->is_selected = false;
                            if (is_null($last_end) || $start >= $last_end) {
                                $j->is_selected = true;
                                $last_end = $end;
                            }

                            $hasil[] = $j;
                        }

                        return view('filament.greedy-modal', [
                            'hasil' => $hasil,
                        ]);
                    })
            ]);
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit'   => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
