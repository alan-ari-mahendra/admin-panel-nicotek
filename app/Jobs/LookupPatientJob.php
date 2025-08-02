<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LookupPatientJob implements ShouldQueue
{
    use Queueable, SerializesModels, InteractsWithQueue, Dispatchable;
    protected $code;
    /**
     * Create a new job instance.
     */
    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = Http::withBasicAuth('ApptFarabi', 'ApptFarabi295')->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'ProviderId' => '5b7596f1-565f-4b5f-b1bb-8b31a9f076ea',
            'BranchId' => '23',
            'org' => '12',
        ])
            ->withoutVerifying()
            ->post('https://demonitcotekapitabebcom.careofme.net/api/wa/Lookup', [
                'Patient_Code' => $this->code,
                'Type' => '4',
            ]);
        $data = $response->json();
        Log::info("Lookup response for code {$this->code}:", $data);
        if (isset($data['items'][0]['Details'])) {
            $details = $data['items'][0]['Details'];
            try {
                $n8nResponse = Http::post('https://iqmal.app.n8n.cloud/webhook-test/send-appointment-notification', [
                    'code' => $this->code,
                    'name' => $details['Patient_Name_En'] ?? null,
                    'mobile' => $details['Patient_Mobile'] ?? null,
                    'email' => $details['Email'] ?? null,
                    'dob' => $details['DOB_Gregorian'] ?? null,
                    'upcoming_appointments' => $details['UpcomingAppointments'] ?? [],
                ]);

                Log::info("Data sent to n8n:", $n8nResponse->json());
            } catch (\Throwable $e) {
                Log::error("Failed to send data to n8n: " . $e->getMessage());
            }
        } else {
            Log::warning("No details found for patient code {$this->code}");
        }
    }
    // try {
    //     Http::post('https://iqmal.app.n8n.cloud/webhook-test/send-appointment-notification', [
    //         'id' => $appointment->id,
}
