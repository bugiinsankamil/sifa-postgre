<?php

namespace App\Filament\Resources\Akademik;

use App\Models\RaporTemplat;
use App\Models\RaporTemplatBagian;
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

class RaporTemplatBagianResource extends Resource
{
    protected static ?string $model = RaporTemplatBagian::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 11;
    protected static ?string $navigationLabel = 'Bagian Templat Rapor';
    protected static ?string $slug = 'akademik/rapor-templat-bagian';
    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('templat_id')->label('Templat Rapor')
                ->options(RaporTemplat::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            TextInput::make('kode')->label('Kode Bagian')->required(),
            TextInput::make('judul')->label('Judul')->required(),
            Select::make('tipe')->label('Tipe Bagian')
                ->options([
                    'nilai_mapel' => 'Nilai Mapel',
                    'deskriptif_mapel' => 'Deskriptif Mapel',
                    'deskriptif_aspek' => 'Deskriptif Aspek',
                    'sikap' => 'Sikap',
                    'ekskul' => 'Ekskul',
                    'kehadiran' => 'Kehadiran',
                    'proyek' => 'Proyek',
                    'tahfidz' => 'Tahfidz',
                    'pertumbuhan' => 'Pertumbuhan',
                    'catatan_wali' => 'Catatan Wali',
                    'kustom' => 'Kustom',
                ])->required(),
            TextInput::make('urutan')->label('Urutan')->default(0)->numeric()->required(),
            Textarea::make('konfigurasi')->label('Konfigurasi (JSON)')->nullable(),
            Checkbox::make('is_tampil')->label('Tampilkan')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('templat.nama')->label('Templat')->sortable()->searchable(),
                TextColumn::make('kode')->label('Kode')->sortable()->searchable(),
                TextColumn::make('judul')->label('Judul')->sortable()->searchable(),
                TextColumn::make('tipe')->label('Tipe')->sortable(),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('is_tampil')->label('Tampilkan')->badge()->sortable(),
            ])
            ->defaultSort('urutan', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListRaporTemplatBagian::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateRaporTemplatBagian::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditRaporTemplatBagian::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['templat']);
    }
}