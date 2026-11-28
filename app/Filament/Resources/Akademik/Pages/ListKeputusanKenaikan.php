<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\KeputusanKenaikanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKeputusanKenaikan extends ListRecords
{
    protected static string $resource = KeputusanKenaikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}