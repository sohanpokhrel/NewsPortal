<?php

namespace App\Filament\Resources\SectionAdResource\Pages;

use App\Filament\Resources\SectionAdResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSectionAd extends EditRecord
{
    protected static string $resource = SectionAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
