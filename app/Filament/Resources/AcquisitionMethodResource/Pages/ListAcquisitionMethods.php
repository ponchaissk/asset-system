<?php

namespace App\Filament\Resources\AcquisitionMethodResource\Pages;

use App\Filament\Resources\AcquisitionMethodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAcquisitionMethods extends ListRecords
{
    protected static string $resource = AcquisitionMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
