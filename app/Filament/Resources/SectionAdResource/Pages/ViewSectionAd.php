<?php

namespace App\Filament\Resources\SectionAdResource\Pages;

use App\Filament\Resources\SectionAdResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSectionAd extends ViewRecord
{
    protected static string $resource = SectionAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
