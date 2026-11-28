<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\KeputusanKenaikan;
use App\Models\Pegawai;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\CabangKonteks;
use App\Exceptions\Akademik\KenaikanKelasException;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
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

class KeputusanKenaikanResource extends Resource
{
    protected static ?string $model = KeputusanKenaikan::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-arrow-path';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 9;
    protected static ?string $navigationLabel = 'Keputusan Kenaikan';
    protected static ?string $slug = 'akademik/keputusan-kenaikan';
    protected static ?string $recordTitleAttribute = 'keputusan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('siswa_id')->label('Siswa')
                ->options(
                    Siswa::with('orang')->orderBy('nis_yayasan')->get()->mapWithKeys(
                        fn ($s) => [$s->id => $s->nis_yayasan.' - '.$s->orang?->nama_lengkap]
                    )
                )->searchable()->required(),
            Select::make('rombel_id')->label('Rombel')
                ->options(Rombel::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('cabang_id')->label('Cabang')
                ->options(Cabang::orderBy('nama')->pluck('nama', 'id'))->required(),
            Select::make('tahun_ajaran_id')->label('Tahun Ajaran')
                ->options(TahunAjaran::orderBy('nama')->pluck('nama', 'id'))->required(),
            Select::make('rombel_tujuan_id')->label('Rombel Tujuan')
                ->options(Rombel::orderBy('nama')->pluck('nama', 'id'))->nullable()->searchable(),
            Select::make('keputusan')->label('Keputusan')
                ->options([
                    'naik' => 'Naik Kelas',
                    'tinggal' => 'Tinggal Kelas',
                    'lulus' => 'Lulus',
                    'pindah' => 'Pindah',
                ])->required(),
            Textarea::make('catatan')->label('Catatan')->nullable(),
            Select::make('ditetapkan_oleh')->label('Ditetapkan Oleh')
                ->options(User::orderBy('username')->pluck('username', 'id'))->required(),
            DatePicker::make('tanggal')->label('Tanggal')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('rombel.nama')->label('Rombel')->sortable(),
                TextColumn::make('cabang.nama')->label('Cabang')->sortable(),
                TextColumn::make('tahunAjaran.nama')->label('Tahun Ajaran')->sortable(),
                TextColumn::make('keputusan')->label('Keputusan')->sortable()->badge(),
                TextColumn::make('tanggal')->label('Tanggal')->date()->sortable(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListKeputusanKenaikan::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateKeputusanKenaikan::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditKeputusanKenaikan::route('/{record}/edit'),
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

    protected static function handleRecordDeletion(Model $record, array $params): void
    {
        /** @var KeputusanKenaikan $record */
        throw new KenaikanKelasException('Keputusan kenaikan tidak dapat dihapus. Nonaktifkan atau ubah status sebagai gantinya.');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['siswa.orang', 'rombel', 'cabang', 'tahunAjaran']);
    }
}