<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TkCeklisCapaian;
use App\Models\TkIndikator;
use App\Support\CabangKonteks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TkCeklisCapaianResource extends Resource
{
    protected static ?string $model = TkCeklisCapaian::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-check';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 18;
    protected static ?string $navigationLabel = 'Ceklis Capaian TK';
    protected static ?string $slug = 'akademik/tk-ceklis-capaian';
    protected static ?string $recordTitleAttribute = 'catatan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('siswa_id')->label('Siswa')
                ->options(
                    Siswa::with('orang')->orderBy('nis_yayasan')->get()->mapWithKeys(
                        fn ($s) => [$s->id => $s->nis_yayasan.' - '.$s->orang?->nama_lengkap]
                    )
                )->searchable()->required(),
            Select::make('cabang_id')->label('Cabang')->nullable()
                ->options(Cabang::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('semester_id')->label('Semester')
                ->options(Semester::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('indikator_id')->label('Indikator')
                ->options(TkIndikator::orderBy('kode')->pluck('kode', 'id'))->searchable()->required(),
            DatePicker::make('tanggal')->label('Tanggal')->required(),
            Select::make('skala_butir_id')->label('Skala Butir')->nullable()
                ->options(\App\Models\SkalaPenilaianButir::orderBy('kode')->pluck('kode', 'id'))->searchable(),
            Textarea::make('catatan')->label('Catatan')->nullable(),
            Select::make('observasi_id')->label('Observasi')->nullable()
                ->options(\App\Models\TkObservasi::orderBy('id')->pluck('id', 'id'))->searchable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('cabang.nama')->label('Cabang')->toggleable()->sortable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('indikator.kode')->label('Indikator')->sortable()->searchable(),
                TextColumn::make('tanggal')->label('Tanggal')->date()->sortable(),
                TextColumn::make('catatan')->label('Catatan')->toggleable()->searchable(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkCeklisCapaian::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkCeklisCapaian::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkCeklisCapaian::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['siswa.orang', 'cabang', 'semester', 'indikator']);
    }
}