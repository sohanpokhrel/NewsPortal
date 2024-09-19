<?php

namespace App\Filament\Resources\PortalResource\Pages;

use App\Filament\Resources\PortalResource;
use App\Models\Portal;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPortals extends ListRecords
{
    protected static string $resource = PortalResource::class;

    protected function getHeaderActions(): array
    {
        if (Portal::count() < 0) {
            return [
                Actions\CreateAction::make(),
            ];
        }
        else {
            return [
            ];
        }
    }
}
