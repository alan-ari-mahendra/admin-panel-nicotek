<?php

namespace App\Filament\Resources\DaftarClinicResource\Pages;

use App\Filament\Resources\DaftarClinicResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDaftarClinics extends ManageRecords
{
    protected static string $resource = DaftarClinicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
