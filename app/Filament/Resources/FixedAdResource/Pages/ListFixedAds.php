<?php

namespace App\Filament\Resources\FixedAdResource\Pages;

use App\Filament\Resources\FixedAdResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFixedAds extends ListRecords
{
    protected static string $resource = FixedAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
