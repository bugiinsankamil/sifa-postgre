<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Rapor;
use App\Models\RaporButir;
use App\Models\RaporTemplatBagian;
use App\Support\CabangKonteks;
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

class RaporButirResource extends Resource
{
    protected static ?string $model = RaporButir::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 13;
    protected static ?string $navigationLabel = 'Butir Rapor';
    protected static ?string $slug = 'akademik/rapor-butir';
    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('rapor_id')->label('Rapor')
                ->options(Rapor::orderBy('id')->pluck('id', 'id'))->searchable()->required(),
            Select::make('bagian_id')->label('Bagian Templat')->nullable()
                ->options(RaporTemplatBagian::orderBy('kode')->pluck('kode', 'id'))->searchable(),
            TextInput::make('urutan')->label('Urutan')->default(0)->numeric()->required(),
            TextInput::make('label')->label('Label')->required(),
            Select::make('ref_type')->label('Tipe Referensi')->nullable()
                ->options([
                    'App\Models\NilaiAkhir' => 'Nilai Akhir',
                    'App\Models\TkObservasi' => 'Observasi TK',
                    'App\Models\TkCeklisCapaian' => 'Ceklis Capaian TK',
                    'kustom' => 'Kustom',
                ])->nullable(),
            TextInput::make('ref_id')->label('ID Referensi')->nullable()->numeric(),
            TextInput::make('nilai_angka')->label('Nilai Angka')->nullable()->numeric()->step(0.01),
            TextInput::make('predikat')->label('Predikat')->nullable(),
            Textarea::make('deskripsi')->label('Deskripsi')->nullable(),
            Textarea::make('data')->label('Data (JSON)')->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rapor.siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('label')->label('Label')->sortable()->searchable(),
                TextColumn::make('bagian.kode')->label('Bagian')->toggleable()->searchable(),
                TextColumn::make('urutan')->label('Urutan')->sortable(),
                TextColumn::make('nilai_angka')->label('Nilai')->numeric()->sortable(),
                TextColumn::make('predikat')->label('Predikat')->toggleable()->sortable(),
            ])
            ->defaultSort('urutan', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListRaporButir::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateRaporButir::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditRaporButir::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['rapor.siswa.orang', 'bagian']);
    }
}