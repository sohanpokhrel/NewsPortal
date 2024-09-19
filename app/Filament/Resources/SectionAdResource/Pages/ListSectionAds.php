<?php

namespace App\Filament\Resources\SectionAdResource\Pages;

use App\Filament\Resources\SectionAdResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSectionAds extends ListRecords
{
    protected static string $resource = SectionAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
