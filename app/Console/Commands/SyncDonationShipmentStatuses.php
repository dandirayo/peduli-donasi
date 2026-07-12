<?php

namespace App\Console\Commands;

use App\Jobs\SyncDonationShipmentStatus;
use App\Models\Donation;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Console\Command;

class SyncDonationShipmentStatuses extends Command
{
    protected $signature = 'donations:sync-shipments';

    protected $description = 'Sinkronkan status pengiriman donasi dari Kurir Simulator.';

    public function handle()
    {
        $count = 0;

        Donation::whereNotNull('resi_kurir')
            ->where('resi_kurir', '!=', '')
            ->whereNotIn('status', [
                PeduliDonasiConstants::DONASI_STATUS_SELESAI,
                PeduliDonasiConstants::STATUS_PENGIRIMAN_SELESAI,
            ])
            ->chunkById(100, function ($donations) use (&$count) {
                foreach ($donations as $donation) {
                    SyncDonationShipmentStatus::dispatch($donation);
                    $count++;
                }
            });

        $this->info($count . ' donasi dijadwalkan untuk sinkronisasi status pengiriman.');

        return 0;
    }
}
