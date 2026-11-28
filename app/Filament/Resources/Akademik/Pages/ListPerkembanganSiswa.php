<?php

namespace App\Filament\Resources\Akademik\Pages;

use App\Filament\Resources\Akademik\PerkembanganSiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPerkembanganSiswa extends ListRecords
{
    protected static string $resource = PerkembanganSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}