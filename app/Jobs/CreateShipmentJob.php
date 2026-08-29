<?php

namespace App\Jobs;

use App\Models\Donation;
use App\Models\Yayasan;
use App\Services\KurirSimulatorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Utils\PeduliDonasiConstants;
use App\Services\DonationStatusService;

class CreateShipmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $donationId;
    public $yayasanId;

    public $tries = 3;
    public $backoff = 60; // wait 1 minute between retries

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($donationId, $yayasanId)
    {
        $this->donationId = $donationId;
        $this->yayasanId = $yayasanId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(KurirSimulatorService $kurirSimulatorService, DonationStatusService $donationStatusService)
    {
        $donation = Donation::find($this->donationId);
        $yayasan = Yayasan::find($this->yayasanId);

        if (!$donation || !$yayasan) {
            return;
        }

        // Check if already has resi (idempotency check)
        if (!empty($donation->resi_kurir)) {
            return; 
        }

        try {
            $shipment = $kurirSimulatorService->createShipment($donation, $yayasan);
            if ($shipment['success']) {
                $donation->resi_kurir = $shipment['resi'];
                $donation->nama_kurir = $shipment['nama_kurir'];
                // Not saving directly, let DonationStatusService transition state
                // But it's an exception here because it sets kurir directly.
                $donation->save();
                
                $donationStatusService->transition(
                    $donation, 
                    $shipment['status'], 
                    null, 
                    'Created shipment automatically via Queue'
                );
            } else {
                throw new \Exception("Gagal membuat shipment di Kurir Simulator.");
            }
        } catch (\Exception $e) {
            Log::error('Kurir simulator create shipment failed.', [
                'donation_id' => $this->donationId,
                'message' => $e->getMessage()
            ]);
            throw $e; // This will trigger a retry
        }
    }
}
