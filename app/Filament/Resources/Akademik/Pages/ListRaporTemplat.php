<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\RaporTemplatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRaporTemplat extends ListRecords
{
    protected static string $resource = RaporTemplatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}