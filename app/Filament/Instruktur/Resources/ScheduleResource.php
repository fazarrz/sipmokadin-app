<?php

namespace App\Filament\Instruktur\Resources;

use App\Filament\Instruktur\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Schedules';
    protected static ?string $pluralLabel = 'Schedules';
    protected static ?int $navigationSort = 1;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_kegiatan')
                    ->label('Activity Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('tanggal')
                    ->label('Date')
                    ->required(),
                Forms\Components\TextInput::make('jam_mulai')
                    ->label('Start Time')
                    ->required(),
                Forms\Components\TextInput::make('jam_selesai')
                    ->label('End Time')
                    ->required(),
                Forms\Components\TextInput::make('lokasi')
                    ->label('Location')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai'   => 'Selesai',
                        'batal'     => 'Batal',
                    ])
                    ->native(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->where('users_id', auth()->id())
            )
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->rowIndex()
                    ->label('No')
                    ->sortable(false)
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('nama_kegiatan')->searchable()
                    ->label('Activity Name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal')->date()->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('jam_mulai')
                    ->label('Start Time')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jam_selesai')
                    ->label('End Time')
                    ->sortable(),
                Tables\Columns\TextColumn::make('lokasi')->searchable()
                    ->label('Location'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->colors([
                        'primary' => 'terjadwal',
                        'success' => 'selesai',
                        'danger'  => 'batal',
                    ]),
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
            ->headerActions([
                Tables\Actions\Action::make('greedy')
                    ->label('Schedule By Greedy')
                    ->icon('heroicon-o-light-bulb')
                    ->modalHeading('Schedule Optimization Results (Greedy)')
                    ->modalSubmitAction(false)
                    ->modalContent(function () {
                        // Ambil semua jadwal user ini
                        $jadwal = Schedule::where('users_id', auth()->id())
                            ->where('status', 'terjadwal')
                            ->orderBy('tanggal')
                            ->orderBy('jam_mulai')
                            ->get();

                        // Algoritma greedy untuk prioritas
                        $last_end = null;
                        foreach ($jadwal as $j) {
                            $start = strtotime($j->jam_mulai);
                            $end   = strtotime($j->jam_selesai);

                            $j->is_selected = false; // default
                            if (is_null($last_end) || $start >= $last_end) {
                                $j->is_selected = true; // prioritas greedy
                                $last_end = $end;
                            }
                        }

                        // Urutkan prioritas di atas
                        $hasil = $jadwal->sortByDesc('is_selected')->values();

                        return view('filament.greedy-modal', [
                            'hasil' => $hasil,
                        ]);
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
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
