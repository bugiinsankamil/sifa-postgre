<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Orang;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TkRefleksiOrangTua;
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

class TkRefleksiOrangTuaResource extends Resource
{
    protected static ?string $model = TkRefleksiOrangTua::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-chat';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 21;
    protected static ?string $navigationLabel = 'Refleksi Orang Tua TK';
    protected static ?string $slug = 'akademik/tk-refleksi-orang-tua';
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
            Select::make('semester_id')->label('Semester')
                ->options(Semester::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('orang_id')->label('Orang Tua/Wali')
                ->options(Orang::orderBy('nama_lengkap')->pluck('nama_lengkap', 'id'))->searchable()->required(),
            DatePicker::make('tanggal')->label('Tanggal')->required(),
            Textarea::make('uraian')->label('Uraian')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('orang.nama_lengkap')->label('Orang Tua/Wali')->sortable()->searchable(),
                TextColumn::make('tanggal')->label('Tanggal')->date()->sortable(),
                TextColumn::make('uraian')->label('Uraian')->toggleable()->searchable(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkRefleksiOrangTua::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkRefleksiOrangTua::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkRefleksiOrangTua::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['siswa.orang', 'semester', 'orang']);
    }
}