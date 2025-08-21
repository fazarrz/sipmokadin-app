<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendancesResource\Pages;
use App\Models\Attendances;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AttendancesResource extends Resource
{
    protected static ?string $model = Attendances::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-s-check-circle';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Pilih schedule
                Forms\Components\Select::make('schedule_id')
                    ->label('Schedule')
                    ->relationship('schedule', 'nama_kegiatan')
                    ->searchable()
                    ->disabledOn('edit'),

                // Pilih UMKM
                Forms\Components\Select::make('umkm_id')
                    ->label('UMKM')
                    ->relationship('umkm', 'nama_usaha')
                    ->searchable()
                    ->disabledOn('edit'),

                // Pilihan hadir / tidak hadir
                Forms\Components\Select::make('status')
                    ->label('Attendance Status')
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
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->rowIndex() 
                    ->label('No')
                    ->sortable(false)
                    ->alignCenter(),
                    
                // Nama kegiatan
                Tables\Columns\TextColumn::make('schedule.nama_kegiatan')
                    ->label('Schedule')
                    ->sortable()
                    ->searchable(),

                // Nama instruktur
                Tables\Columns\TextColumn::make('schedule.instruktur.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),

                // Nama UMKM
                Tables\Columns\TextColumn::make('umkm.nama_usaha')
                    ->label('UMKM')
                    ->sortable()
                    ->searchable(),

                // Status dengan badge warna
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
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Attendance')
                    ->options([
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak Hadir',
        ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn () => route('attendances.export.excel'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('attendances.export.pdf'))
                    ->openUrlInNewTab(),
            ])
            ->actionsColumnLabel('Actions')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
