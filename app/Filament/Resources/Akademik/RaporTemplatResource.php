<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\Jenjang;
use App\Models\Kurikulum;
use App\Models\RaporTemplat;
use App\Models\Sekolah;
use App\Models\TahunAjaran;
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

class RaporTemplatResource extends Resource
{
    protected static ?string $model = RaporTemplat::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 10;
    protected static ?string $navigationLabel = 'Templat Rapor';
    protected static ?string $slug = 'akademik/rapor-templat';
    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('sekolah_id')->label('Sekolah')->nullable()
                ->options(Sekolah::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('jenjang_id')->label('Jenjang')->nullable()
                ->options(Jenjang::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('kurikulum_id')->label('Kurikulum')->nullable()
                ->options(Kurikulum::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('tahun_ajaran_id')->label('Tahun Ajaran')->nullable()
                ->options(TahunAjaran::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('cabang_id')->label('Cabang')->nullable()
                ->options(Cabang::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            TextInput::make('kode')->label('Kode')->required()->unique(ignoreRecord: true),
            TextInput::make('nama')->label('Nama')->required(),
            Select::make('jenis_penilaian')->label('Jenis Penilaian')
                ->options([
                    'angka' => 'Angka',
                    'deskriptif' => 'Deskriptif',
                    'campuran' => 'Campuran',
                ])->default('angka')->required(),
            Textarea::make('pengaturan')->label('Pengaturan (JSON)')->nullable(),
            Checkbox::make('is_aktif')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')->label('Kode')->sortable()->searchable(),
                TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
                TextColumn::make('jenis_penilaian')->label('Jenis Penilaian')->sortable(),
                TextColumn::make('sekolah.nama')->label('Sekolah')->toggleable()->searchable(),
                TextColumn::make('jenjang.nama')->label('Jenjang')->toggleable()->searchable(),
                TextColumn::make('cabang.nama')->label('Cabang')->toggleable()->sortable(),
                TextColumn::make('is_aktif')->label('Aktif')->badge()->sortable(),
            ])
            ->defaultSort('nama', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListRaporTemplat::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateRaporTemplat::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditRaporTemplat::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['sekolah', 'jenjang', 'kurikulum', 'tahunAjaran', 'cabang']);
    }
}