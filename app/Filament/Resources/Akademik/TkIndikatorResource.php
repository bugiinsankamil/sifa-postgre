<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Tingkat;
use App\Models\TkAspek;
use App\Models\TkIndikator;
use App\Support\CabangKonteks;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TkIndikatorResource extends Resource
{
    protected static ?string $model = TkIndikator::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-bars-arrow-down';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 15;
    protected static ?string $navigationLabel = 'Indikator TK';
    protected static ?string $slug = 'akademik/tk-indikator';
    protected static ?string $recordTitleAttribute = 'kode';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('aspek_id')->label('Aspek')->options(
                TkAspek::orderBy('nama')->pluck('nama', 'id')
            )->searchable()->required(),
            Select::make('tingkat_id')->label('Tingkat')
                ->options(Tingkat::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            TextInput::make('kode')->label('Kode')->nullable()->unique(ignoreRecord: true),
            Textarea::make('uraian')->label('Uraian')->required(),
            TextInput::make('urutan')->label('Urutan')->default(0)->numeric()->required(),
            Checkbox::make('is_aktif')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('aspek.nama')->label('Aspek')->sortable()->searchable(),
                TextColumn::make('tingkat.nama')->label('Tingkat')->sortable()->searchable(),
                TextColumn::make('kode')->label('Kode')->sortable()->searchable(),
                TextColumn::make('uraian')->label('Uraian')->toggleable()->searchable(),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('is_aktif')->label('Aktif')->badge()->sortable(),
            ])
            ->defaultSort('urutan', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkIndikator::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkIndikator::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkIndikator::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return app(CabangKonteks::class)->punyaPeran([
            'sysadmin', 'yayasan', 'direktur', 'kepala_cabang', 'kepala_sekolah',
            'wakil_kepala_sekolah', 'pj_program', 'admin', 'staf_servis',
        ]);
    }

    public static function canEdit(Model $record): bool
    {
        return static::canCreate();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['aspek', 'tingkat']);
    }
}