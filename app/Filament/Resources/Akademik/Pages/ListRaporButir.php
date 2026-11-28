<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\RaporButirResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRaporButir extends ListRecords
{
    protected static string $resource = RaporButirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}