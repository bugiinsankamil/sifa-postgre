<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\TkCeklisCapaianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkCeklisCapaian extends ListRecords
{
    protected static string $resource = TkCeklisCapaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}