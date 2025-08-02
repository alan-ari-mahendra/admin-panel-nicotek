<?php

use App\Jobs\LookupPatientJob;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});
Route::get('/manual-lookup/{code}', function ($code) {
    $response = Http::withBasicAuth('ApptFarabi', 'ApptFarabi295')->withHeaders([
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
        'ProviderId' => '5b7596f1-565f-4b5f-b1bb-8b31a9f076ea',
        'BranchId' => '23',
        'org' => '12',
    ])
        ->withoutVerifying()
        ->post('https://demonitcotekapitabebcom.careofme.net/api/wa/Lookup', [
            'Patient_Code' => $code,
            'Type' => '4',
        ]);

    dd($response->json());
});
Route::get('/test-lookup-job/{code}', function ($code) {
    $job = new LookupPatientJob($code);
    $job->handle();
    return 'Job executed!';
});
require __DIR__ . '/auth.php';
