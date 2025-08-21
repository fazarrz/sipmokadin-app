<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgressResource\Pages;
use App\Models\Progress;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

class ProgressResource extends Resource
{
    protected static ?string $model = Progress::class;
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?int $navigationSort = 4;


    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('umkm_id')
                ->label('UMKM')
                ->relationship('umkm', 'nama_usaha')
                ->required()
                ->disabledOn('edit'), 

            Forms\Components\Select::make('schedule_id')
                ->label('Activity')
                ->relationship('schedule', 'nama_kegiatan')
                ->required()
                ->disabledOn('edit'), 

           Forms\Components\Placeholder::make('instruktur')
                ->label('Instructor')
                ->content(fn ($record) => $record?->schedule?->instruktur?->name ?? '-')
                ->extraAttributes([
                    'class' => 'block w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-gray-700 shadow-sm focus:outline-none sm:text-sm'
                ]),
            Forms\Components\TextInput::make('progress')
                ->label('Progress (%)')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->suffix('%')
                ->required(),

            Forms\Components\DatePicker::make('progress_date')
                ->label('Progress Date'),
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
                Tables\Columns\TextColumn::make('umkm.nama_usaha')
                    ->label('UMKM')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('schedule.nama_kegiatan')
                    ->label('Activity')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('schedule.instruktur.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('progress_date')
                    ->label('Progress Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('progress')
                    ->label('Progress')
                    ->suffix('%')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state < 40 => 'danger', 
                        $state < 70 => 'warning',  
                        default => 'success',      
                    }),
            ])
            ->filters([])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn () => route('progress.export.excel'))
                    ->openUrlInNewTab(),

                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('progress.export.pdf'))
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->actionsColumnLabel('Actions')
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListProgress::route('/'),
            'create' => Pages\CreateProgress::route('/create'),
            'edit' => Pages\EditProgress::route('/{record}/edit'),
        ];
    }
}
