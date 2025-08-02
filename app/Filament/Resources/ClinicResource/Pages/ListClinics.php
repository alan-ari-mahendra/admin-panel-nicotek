<?php

namespace App\Filament\Resources\ClinicResource\Pages;

use App\Filament\Resources\ClinicResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Collection;

class ListClinics extends ListRecords
{
    protected static string $resource = ClinicResource::class;
    // protected function getClinicRecords():Collection
    // {
    //     $username="ApptFarabi";
    //     $password="ApptFarabi295";
    // }
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
