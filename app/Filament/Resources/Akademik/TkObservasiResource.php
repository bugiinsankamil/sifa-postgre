<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\Rombel;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TkAspek;
use App\Models\TkObservasi;
use App\Models\TkTema;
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

class TkObservasiResource extends Resource
{
    protected static ?string $model = TkObservasi::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-eye';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 17;
    protected static ?string $navigationLabel = 'Observasi TK';
    protected static ?string $slug = 'akademik/tk-observasi';
    protected static ?string $recordTitleAttribute = 'uraian';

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
            Select::make('rombel_id')->label('Rombel')->nullable()
                ->options(Rombel::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('semester_id')->label('Semester')
                ->options(Semester::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('tema_id')->label('Tema')->nullable()
                ->options(TkTema::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('aspek_id')->label('Aspek')->nullable()
                ->options(TkAspek::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            DatePicker::make('tanggal')->label('Tanggal')->required(),
            Textarea::make('kegiatan')->label('Kegiatan')->nullable(),
            Textarea::make('uraian')->label('Uraian')->required(),
            Textarea::make('interpretasi')->label('Interpretasi')->nullable(),
            Textarea::make('tindak_lanjut')->label('Tindak Lanjut')->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('cabang.nama')->label('Cabang')->toggleable()->sortable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('tema.nama')->label('Tema')->toggleable()->searchable(),
                TextColumn::make('aspek.nama')->label('Aspek')->toggleable()->searchable(),
                TextColumn::make('tanggal')->label('Tanggal')->date()->sortable(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkObservasi::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkObservasi::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkObservasi::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['siswa.orang', 'cabang', 'rombel', 'semester', 'tema', 'aspek']);
    }
}