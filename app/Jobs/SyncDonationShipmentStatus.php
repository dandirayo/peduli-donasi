<?php

namespace App\Jobs;

use App\Models\Donation;
use App\Services\KurirSimulatorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncDonationShipmentStatus implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $tries = 3;
    public $timeout = 60;
    public $backoff = 30; // wait 30 seconds before retrying
    public $maxExceptions = 2; // fail after 2 exceptions

    private $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function handle(KurirSimulatorService $kurirSimulatorService, \App\Services\DonationStatusService $donationStatusService)
    {
        $status = $kurirSimulatorService->getShipmentStatus($this->donation->resi_kurir);
        if ($status !== '') {
            $donationStatusService->transition(
                $this->donation,
                $status,
                null,
                'Sync from Kurir Simulator via Queue'
            );
        } else {
            throw new \Exception("Gagal cek status shipment: " . $this->donation->resi_kurir);
        }
    }
}
