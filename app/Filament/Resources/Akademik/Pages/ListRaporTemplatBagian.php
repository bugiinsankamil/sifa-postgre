<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\RaporTemplatBagianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRaporTemplatBagian extends ListRecords
{
    protected static string $resource = RaporTemplatBagianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}