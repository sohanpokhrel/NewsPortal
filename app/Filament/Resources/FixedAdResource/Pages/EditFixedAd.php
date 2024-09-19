<?php

namespace App\Filament\Resources\FixedAdResource\Pages;

use App\Filament\Resources\FixedAdResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFixedAd extends EditRecord
{
    protected static string $resource = FixedAdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
