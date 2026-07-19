<?php

namespace Database\Seeders;

use App\Services\YayasanAccountService;
use Illuminate\Database\Seeder;

class YayasanAccountSeeder extends Seeder
{
    public function run(YayasanAccountService $yayasanAccountService)
    {
        $yayasanAccountService->syncAll();
    }
}
