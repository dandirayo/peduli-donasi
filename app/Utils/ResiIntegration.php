<?php

namespace App\Utils;

use App\Services\KurirSimulatorService;

class ResiIntegration
{
    public static function getResiStatus($resi) {
        return app(KurirSimulatorService::class)->getShipmentStatus($resi);
    }
}
