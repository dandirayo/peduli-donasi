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

    public $timeout = 20;

    private $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function handle(KurirSimulatorService $kurirSimulatorService)
    {
        $kurirSimulatorService->syncDonationStatus($this->donation);
    }
}
