<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Sushi\Sushi;

class Clinic extends Model
{
    use Sushi;
    public function getRows()
    {
        $response = Http::withBasicAuth('ApptFarabi', 'ApptFarabi295')
            ->withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'ProviderId' => '5b7596f1-565f-4b5f-b1bb-8b31a9f076ea',
                'BranchId' => '23',
                'org' => '12'
            ])
            ->withoutVerifying()
            ->post('https://demonitcotekapitabebcom.careofme.net/api/Clinic/GetClinics');
        $clinics = Arr::map($response['Clinics'], function ($item) {
            return Arr::only(
                $item,
                [
                    'Clinic_Code',
                    'CodeType',
                    'CodeDefinition',
                    'CodeDescriptionEn',
                    'CodeDescriptionAr',
                    'CodeUnique',
                ]
            );
        });
        // dd($clinics);
        return $clinics;
        // $json = $response->json();
        // dd($json);
    }
}
