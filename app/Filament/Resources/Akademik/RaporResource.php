<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Rapor;
use App\Models\RaporTemplat;
use App\Models\Siswa;
use App\Models\User;
use App\Support\CabangKonteks;
use App\Exceptions\Akademik\RaporException;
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

class RaporResource extends Resource
{
    protected static ?string $model = Rapor::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 12;
    protected static ?string $navigationLabel = 'Rapor';
    protected static ?string $slug = 'akademik/rapor';
    protected static ?string $recordTitleAttribute = 'nomor';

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
                ->options(\App\Models\Rombel::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('semester_id')->label('Semester')
                ->options(\App\Models\Semester::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('cabang_id')->label('Cabang')->nullable()
                ->options(\App\Models\Cabang::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('templat_id')->label('Templat')
                ->options(RaporTemplat::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            TextInput::make('nomor')->label('Nomor Rapor')->nullable()->unique(ignoreRecord: true),
            Textarea::make('catatan_wali_kelas')->label('Catatan Wali Kelas')->nullable(),
            Select::make('status')->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'diverifikasi' => 'Diverifikasi',
                    'terbit' => 'Terbit',
                ])->default('draft')->required(),
            Select::make('ditandatangani_oleh')->label('Ditandatangani Oleh')->nullable()
                ->options(User::orderBy('username')->pluck('username', 'id'))->searchable(),
            DatePicker::make('tanggal_terbit')->label('Tanggal Terbit')->nullable(),
            Textarea::make('data_tambahan')->label('Data Tambahan (JSON)')->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('rombel.nama')->label('Rombel')->sortable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('cabang.nama')->label('Cabang')->toggleable()->sortable(),
                TextColumn::make('templat.nama')->label('Templat')->sortable(),
                TextColumn::make('nomor')->label('Nomor')->sortable()->searchable(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
                TextColumn::make('tanggal_terbit')->label('Tanggal Terbit')->date()->sortable(),
            ])
            ->defaultSort('tanggal_terbit', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListRapor::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateRapor::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditRapor::route('/{record}/edit'),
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
        /** @var Rapor $record */
        if ($record->status === 'terbit') {
            throw new RaporException('Rapor yang sudah diterbitkan tidak dapat dihapus.');
        }
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['siswa.orang', 'rombel', 'semester', 'cabang', 'templat']);
    }
}