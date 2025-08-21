<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmkmResource\Pages;
use App\Models\Umkm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use App\Exports\UmkmExport;


class UmkmResource extends Resource
{
    protected static ?string $model = Umkm::class;
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'Umkms';
    protected static ?string $pluralModelLabel = 'Umkms';
    protected static ?int $navigationSort = 2;
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_usaha')
                    ->label('Business Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('kategori')
                    ->label('Category')
                    ->options([
                        'Makanan & Minuman' => 'Makanan & Minuman',
                        'Fashion'           => 'Fashion',
                        'Kerajinan'         => 'Kerajinan',
                        'Jasa'              => 'Jasa',
                        'Lainnya'           => 'Lainnya',
                    ])
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('pemilik')
                    ->label('Owner')
                    ->disabledOn('edit'),

                Forms\Components\TextInput::make('alamat')
                    ->label('Address')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('telepon')
                    ->label('Phone')
                    ->maxLength(255),

                Forms\Components\Textarea::make('deskripsi')
                    ->label('Description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('nama_usaha')
                    ->label('Business Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pemilik')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('alamat')
                    ->label('Address')
                    ->limit(30),

                Tables\Columns\TextColumn::make('telepon')
                    ->label('Phone'),
                
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Category Filter')
                    ->options([
                        'Makanan & Minuman' => 'Makanan & Minuman',
                        'Fashion'           => 'Fashion',
                        'Kerajinan'         => 'Kerajinan',
                        'Jasa'              => 'Jasa',
                        'Lainnya'           => 'Lainnya',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                  Action::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(route('umkm.export.excel'))
                    ->openUrlInNewTab(),

                Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->url(route('umkm.export.pdf'))
                    ->openUrlInNewTab(),
            ])

            ->actionsColumnLabel('Actions') 
            ->bulkActions([
                // Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUmkms::route('/'),
            'create' => Pages\CreateUmkm::route('/create'),
            'edit'   => Pages\EditUmkm::route('/{record}/edit'),
        ];
    }
}
