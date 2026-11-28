<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\PerkembanganSiswa;
use App\Models\Pegawai;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Semester;
use App\Support\CabangKonteks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PerkembanganSiswaResource extends Resource
{
    protected static ?string $model = PerkembanganSiswa::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-chart-bar';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 8;
    protected static ?string $navigationLabel = 'Perkembangan Siswa';
    protected static ?string $slug = 'akademik/perkembangan-siswa';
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
            Select::make('cabang_id')->label('Cabang')
                ->options(Cabang::orderBy('nama')->pluck('nama', 'id'))->required(),
            Select::make('tahun_ajaran_id')->label('Tahun Ajaran')
                ->options(TahunAjaran::orderBy('nama')->pluck('nama', 'id'))->required(),
            Select::make('semester_id')->label('Semester')->nullable()
                ->options(Semester::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            TextInput::make('aspek_ref')->label('Referensi Aspek')->required(),
            Textarea::make('uraian')->label('Uraian')->required(),
            TextInput::make('skor')->label('Skor')->numeric()->step(0.01)->nullable(),
            Select::make('pencatat_id')->label('Pencatat')->nullable()
                ->options(Pegawai::orderBy('nip_yayasan')->pluck('nip_yayasan', 'id'))->searchable(),
            DatePicker::make('tanggal')->label('Tanggal')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('cabang.nama')->label('Cabang')->sortable(),
                TextColumn::make('tahunAjaran.nama')->label('Tahun Ajaran')->sortable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('aspek_ref')->label('Aspek')->sortable(),
                TextColumn::make('skor')->label('Skor')->numeric()->sortable(),
                TextColumn::make('tanggal')->label('Tanggal')->date()->sortable(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListPerkembanganSiswa::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreatePerkembanganSiswa::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditPerkembanganSiswa::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['siswa.orang', 'cabang', 'tahunAjaran', 'semester']);
    }
}