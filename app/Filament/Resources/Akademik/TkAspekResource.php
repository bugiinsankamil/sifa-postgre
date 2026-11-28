<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Kurikulum;
use App\Models\TkAspek;
use App\Support\CabangKonteks;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TkAspekResource extends Resource
{
    protected static ?string $model = TkAspek::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-bars-arrow-down';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 14;
    protected static ?string $navigationLabel = 'Aspek TK';
    protected static ?string $slug = 'akademik/tk-aspek';
    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('kurikulum_id')->label('Kurikulum')->nullable()
                ->options(Kurikulum::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('induk_id')->label('Aspek Induk')->nullable()
                ->options(TkAspek::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            TextInput::make('kode')->label('Kode')->required()->unique(ignoreRecord: true),
            TextInput::make('nama')->label('Nama')->required(),
            TextInput::make('urutan')->label('Urutan')->default(0)->numeric()->required(),
            Checkbox::make('is_aktif')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')->label('Kode')->sortable()->searchable(),
                TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
                TextColumn::make('kurikulum.nama')->label('Kurikulum')->toggleable()->searchable(),
                TextColumn::make('induk.nama')->label('Aspek Induk')->toggleable()->searchable(),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('is_aktif')->label('Aktif')->badge()->sortable(),
            ])
            ->defaultSort('urutan', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkAspek::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkAspek::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkAspek::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['kurikulum', 'induk']);
    }
}