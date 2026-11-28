<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\TkIndikatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTkIndikator extends ListRecords
{
    protected static string $resource = TkIndikatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}