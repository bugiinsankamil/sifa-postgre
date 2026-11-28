<?php

namespace App\Filament\Resources\Akademik;

use App\Models\Semester;
use App\Models\Siswa;
use App\Models\TkAsesmenSemester;
use App\Models\TkAspek;
use App\Support\CabangKonteks;
use App\Exceptions\Akademik\PenilaianTkException;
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

class TkAsesmenSemesterResource extends Resource
{
    protected static ?string $model = TkAsesmenSemester::class;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-m-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Akademik';
    protected static ?int $navigationSort = 20;
    protected static ?string $navigationLabel = 'Asesmen Semester TK';
    protected static ?string $slug = 'akademik/tk-asesmen-semester';
    protected static ?string $recordTitleAttribute = 'deskripsi';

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
            Select::make('aspek_id')->label('Aspek')
                ->options(TkAspek::orderBy('nama')->pluck('nama', 'id'))->searchable()->required(),
            Select::make('skala_butir_id')->label('Skala Butir')->nullable()
                ->options(\App\Models\SkalaPenilaianButir::orderBy('kode')->pluck('kode', 'id'))->searchable(),
            Textarea::make('deskripsi')->label('Deskripsi')->required(),
            Select::make('status')->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'final' => 'Final',
                ])->default('draft')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('siswa.orang.nama_lengkap')->label('Siswa')->sortable()->searchable(),
                TextColumn::make('semester.nama')->label('Semester')->sortable(),
                TextColumn::make('aspek.nama')->label('Aspek')->sortable()->searchable(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
                TextColumn::make('deskripsi')->label('Deskripsi')->toggleable()->searchable(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\Akademik\Pages\ListTkAsesmenSemester::route('/'),
            'create' => \App\Filament\Resources\Akademik\Pages\CreateTkAsesmenSemester::route('/create'),
            'edit' => \App\Filament\Resources\Akademik\Pages\EditTkAsesmenSemester::route('/{record}/edit'),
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
        /** @var TkAsesmenSemester $record */
        if ($record->status === 'final') {
            throw new PenilaianTkException('Asesmen yang sudah final tidak dapat dihapus.');
        }
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['siswa.orang', 'semester', 'aspek']);
    }
}