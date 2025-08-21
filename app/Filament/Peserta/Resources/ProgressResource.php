<?php

namespace App\Filament\Peserta\Resources;

use App\Filament\Peserta\Resources\ProgressResource\Pages;
use App\Filament\Peserta\Resources\ProgressResource\RelationManagers;
use App\Models\Progress;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
class ProgressResource extends Resource
{
    protected static ?string $model = Progress::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('umkm_id')
                    ->relationship('umkm', 'nama_usaha')
                    ->label('UMKM')
                    ->disabledOn('edit'),

                Forms\Components\Select::make('schedule_id')
                    ->relationship('schedule', 'nama_kegiatan')
                    ->label('Schedule')
                    ->disabledOn('edit'),

                Forms\Components\TextInput::make('progress')
                    ->numeric()
                    ->label('Progress (%)')
                    ->required(),

                Forms\Components\DatePicker::make('progress_date')
                    ->label('Progress Date')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // hanya tampilkan progress untuk jadwal yang dimiliki instruktur login
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->whereHas('umkm', fn ($q) =>
                    $q->where('user_id', auth()->id())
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

                Tables\Columns\TextColumn::make('progress')
                    ->label('Progress (%)')
                    ->badge()
                    ->color(fn ($state) => $state >= 70 ? 'success' : 'warning'),

                Tables\Columns\TextColumn::make('progress_date')
                    ->label('Progress Date')
                    ->date('d M Y'),
            ])
            ->filters([
            // Filter berdasarkan nama_kegiatan (schedule)
                Tables\Filters\SelectFilter::make('schedule_id')
                    ->label('Filter Schedule')
                    ->options(function () {
                        return \App\Models\Schedule::where('users_id', auth()->id())
                            ->pluck('nama_kegiatan', 'id');
                    })
                ->searchable(),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn () => route('progress.export.excel'))
                    ->color('primary'),
                
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('progress.export.pdf'))
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function canViewAny(): bool
    {
        // hanya instruktur yang bisa akses
        return auth()->user()?->role === 'peserta';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProgress::route('/'),
            'create' => Pages\CreateProgress::route('/create'),
            'edit' => Pages\EditProgress::route('/{record}/edit'),
        ];
    }
}
