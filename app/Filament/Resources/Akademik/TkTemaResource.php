<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Cabang;
use App\Models\Semester;
use App\Models\Sekolah;
use App\Models\TahunAjaran;
use App\Models\TkTema;
use App\Support\CabangKonteks;
use Filament\Forms\Components\DatePicker;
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

class TkTemaResource extends Resource
{
    protected static ?string $model = TkTema::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-calendar';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 16;
    protected static ?string $navigationLabel = 'Tema TK';
    protected static ?string $slug = 'akademik/tk-tema';
    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('sekolah_id')->label('Sekolah')->required()
                ->options(\App\Models\Sekolah::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('cabang_id')->label('Cabang')->nullable()
                ->options(Cabang::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('tahun_ajaran_id')->label('Tahun Ajaran')->required()
                ->options(TahunAjaran::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            Select::make('semester_id')->label('Semester')->required()
                ->options(Semester::orderBy('nama')->pluck('nama', 'id'))->searchable(),
            TextInput::make('nama')->label('Nama Tema')->required(),
            TextInput::make('subtema')->label('Subtema')->nullable(),
            DatePicker::make('tanggal_mulai')->label('Tanggal Mulai')->nullable(),
            DatePicker::make('tanggal_selesai')->label('Tanggal Selesai')->nullable(),
            TextInput::make('urutan')->label('Urutan')->default(0)->numeric()->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sekolah.nama')->label('Sekolah')->sortable()->searchable(),
                TextColumn::make('cabang.nama')->label('Cabang')->toggleable()->sortable(),
                TextColumn::make('tahunAjaran.nama')->label('Tahun Ajaran')->sortable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('nama')->label('Nama Tema')->sortable()->searchable(),
                TextColumn::make('subtema')->label('Subtema')->toggleable()->searchable(),
                TextColumn::make('tanggal_mulai')->label('Mulai')->date()->sortable(),
                TextColumn::make('tanggal_selesai')->label('Selesai')->date()->sortable(),
            ])
            ->defaultSort('urutan', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkTema::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkTema::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkTema::route('/{record}/edit'),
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
        return parent::getEloquentQuery()->with(['sekolah', 'cabang', 'tahunAjaran', 'semester']);
    }
}