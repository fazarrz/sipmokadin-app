<?php

namespace App\Filament\Peserta\Resources;

use App\Filament\Peserta\Resources\EvaluationResource\Pages;
use App\Filament\Peserta\Resources\EvaluationResource\RelationManagers;
use App\Models\Evaluation;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;

class EvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?int $navigationSort = 4;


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
                    ->label('Evaluation Date')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // hanya tampilkan evaluasi untuk jadwal yang dimiliki instruktur login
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
                    ->date('d M Y')
                    ->sortable(),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('schedule_id')
                    ->label('Filter Schedule')
                    ->options(function () {
                        return Schedule::whereHas('umkms', fn ($q) =>
                            $q->where('user_id', auth()->id())
                        )->pluck('nama_kegiatan', 'id');
                    })  
                    ->searchable(),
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
            ->actions([
                Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListEvaluations::route('/'),
            'create' => Pages\CreateEvaluation::route('/create'),
            'edit' => Pages\EditEvaluation::route('/{record}/edit'),
        ];
    }
}
