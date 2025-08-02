<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;

class ClinicList extends Page implements HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string $view = 'filament.pages.clinic-list';
    protected static ?string $title = 'Clinic List';

    // public function table(Table $table): Table
    // {
    //     return $table
    //         ->columns([
    //             TextColumn::make('title'),
    //             TextColumn::make('category'),
    //             TextColumn::make('price')->money(),
    //         ]);
    // }

    // public function getTableRecords(): array
    // {
    //     return Http::baseUrl('https://dummyjson.com')
    //         ->get('products')
    //         ->collect()
    //         ->get('products', []);
    // }

    public function table(Table $table): Table
    {
        return $table
            ->records(
                fn(): array => Http::baseUrl('https://dummyjson.com')
                    ->get('products')
                    ->collect()
                    ->get('products', [])
            )
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('category'),
                TextColumn::make('price')
                    ->money(),
            ]);
        // return $table
        //     ->columns([
        //         TextColumn::make('Clinic_Code')->label('Clinic Code'),
        //         TextColumn::make('CodeType'),
        //         TextColumn::make('CodeDefinition'),
        //         TextColumn::make('CodeDescriptionEn')->label('Desc (EN)'),
        //     ])
        //     ->paginated(false);

    }

    // public function getTableRecords(): EloquentCollection
    // {
    //     $response = Http::withBasicAuth('iqmal', 'iqmalr')
    //         ->withHeaders([
    //             'Accept' => 'application/json',
    //             'Content-Type' => 'application/json',
    //             'ProviderId' => '5b7596f1-565f-4b5f-b1bb-8b31a9f076ea',
    //         ])
    //         ->withoutVerifying()
    //         ->post('https://demonitcotekapitabebcom.careofme.net/api/Clinic/GetClinics');

    //     // return collect($response->json('Clinics'));
    //     return EloquentCollection::make($response->json('Clinics'));
    // }
}
