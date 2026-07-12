<?php

namespace App\Providers;

use App\Models\ActivityYayasan;
use App\Models\Donation;
use App\Models\ProgramYayasan;
use App\Models\Yayasan;
use App\Policies\ActivityYayasanPolicy;
use App\Policies\DonationPolicy;
use App\Policies\ProgramYayasanPolicy;
use App\Policies\YayasanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        ActivityYayasan::class => ActivityYayasanPolicy::class,
        Donation::class => DonationPolicy::class,
        ProgramYayasan::class => ProgramYayasanPolicy::class,
        Yayasan::class => YayasanPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
