<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EvaluationResource\Pages;
use App\Models\Evaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('schedule_id')
                    ->label('Schedule')
                    ->relationship('schedule', 'nama_kegiatan')
                    ->required()
                    ->disabledOn('edit'),

                Forms\Components\Select::make('umkm_id')
                    ->label('UMKM')
                    ->relationship('umkm', 'nama_usaha')
                    ->required()
                    ->disabledOn('edit'),

                // tampilkan instruktur otomatis (readonly, ambil atribut "name" dari relasi schedule -> instruktur)
                Forms\Components\Placeholder::make('instruktur')
                    ->label('Instructor')
                    ->content(fn ($record) => $record?->schedule?->instruktur?->name ?? '-')
                    ->extraAttributes([
                        'class' => 'block w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-gray-700 shadow-sm focus:outline-none sm:text-sm'
                    ]),

                Forms\Components\Select::make('skor')
                    ->label('Score')
                    ->options([
                        1 => '1',
                        2 => '2',
                        3 => '3',
                        4 => '4',
                        5 => '5',
                    ])
                    ->required()
                    ->native(false), // biar tampil dropdown cantik


                Forms\Components\Textarea::make('komentar')
                    ->label('Comment')
                    ->columnSpanFull(),

                Forms\Components\DatePicker::make('tanggal_evaluasi')
                    ->label('Evaluation Date'),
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
                    
                Tables\Columns\TextColumn::make('schedule.nama_kegiatan')
                    ->label('Schedule')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('umkm.nama_usaha')
                    ->label('UMKM')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('schedule.instruktur.name')
                    ->label('Instructor')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('skor')
                    ->label('Score')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        1, 2 => 'danger',   // merah
                        3 => 'warning',     // kuning
                        4, 5 => 'success',  // hijau
                        default => 'gray',
                    }),


                Tables\Columns\TextColumn::make('tanggal_evaluasi')
                    ->label('Evaluation Date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\Action::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn () => route('evaluations.export.excel')),

                Tables\Actions\Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-text')
                    ->url(fn () => route('evaluations.export.pdf'))
                    ->openUrlInNewTab(),
            ])

            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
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
            'index' => Pages\ListEvaluations::route('/'),
            'create' => Pages\CreateEvaluation::route('/create'),
            'edit' => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
