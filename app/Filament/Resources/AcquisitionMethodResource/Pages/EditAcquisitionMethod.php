<?php

namespace App\Filament\Resources\AcquisitionMethodResource\Pages;

use App\Filament\Resources\AcquisitionMethodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAcquisitionMethod extends EditRecord
{
    protected static string $resource = AcquisitionMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
