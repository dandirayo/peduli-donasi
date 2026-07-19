<?php

namespace App\Console\Commands;

use App\Services\YayasanAccountService;
use Illuminate\Console\Command;

class SyncYayasanUsers extends Command
{
    protected $signature = 'yayasan:sync-users {--reset-password : Reset password semua akun yayasan menjadi yayasan}';

    protected $description = 'Membuat atau menyinkronkan akun user untuk setiap yayasan.';

    public function handle(YayasanAccountService $yayasanAccountService)
    {
        $count = $yayasanAccountService->syncAll((bool) $this->option('reset-password'));

        $this->info($count . ' akun yayasan berhasil disinkronkan.');

        return self::SUCCESS;
    }
}
