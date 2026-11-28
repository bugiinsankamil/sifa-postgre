<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\TkAsesmenSemesterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkAsesmenSemester extends ListRecords
{
    protected static string $resource = TkAsesmenSemesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}