<?php

namespace App\Filament\Instruktur\Resources;

use App\Filament\Instruktur\Resources\AttendancesResource\Pages;
use App\Models\Attendances;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;

class AttendancesResource extends Resource
{
    protected static ?string $model = Attendances::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-s-check-circle';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('schedule_id')
                    ->relationship('schedule', 'nama_kegiatan')
                    ->label('Schedule')
                    ->disabledOn('edit'),

                Forms\Components\Select::make('umkm_id')
                    ->relationship('umkm', 'nama_usaha')
                    ->label('UMKM')
                    ->disabledOn('edit'),

                Forms\Components\Select::make('status')
                    ->label('Attendance')
                    ->options([
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak Hadir',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Batasi data sesuai instruktur login
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->whereHas('schedule', fn ($q) =>
                    $q->where('users_id', auth()->id())
                )
            )
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->rowIndex() 
                    ->label('No')
                    ->sortable(false)
                    ->alignCenter(),
                    
                Tables\Columns\TextColumn::make('schedule.nama_kegiatan')
                    ->label('Schedule')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('umkm.nama_usaha')
                    ->label('UMKM')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Attendance')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak Hadir',
                    })
                    ->color(fn ($state) => match ($state) {
                        'hadir' => 'success',      // hijau
                        'tidak_hadir' => 'danger', // merah
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('schedule_id')
                    ->label('Filter Schedule')
                    ->options(function () {
                        return Schedule::where('users_id', auth()->id())
                            ->pluck('nama_kegiatan', 'id');
                    })
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Attendance')
                    ->options([
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak Hadir',
                    ]),
            ])
            
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn () => route('attendances.export.excel'))
                    ->openUrlInNewTab(),

                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('attendances.export.pdf'))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendances::route('/create'),
            'edit' => Pages\EditAttendances::route('/{record}/edit'),
        ];
    }
}
