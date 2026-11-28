<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\TkTemaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkTema extends ListRecords
{
    protected static string $resource = TkTemaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}