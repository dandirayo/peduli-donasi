<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            RoleSeeder::class,
            SiteSettingSeeder::class,
            KategoriDonasiSeeder::class,
        ]);

        if (app()->environment('production')) {
            $this->command->info('Production environment detected. Core seeders executed.');
            $this->command->warn('To create an admin user in production, use: php artisan make:admin');
        } else {
            $this->command->info('Local environment detected. Executing dummy seeders.');
            $this->call([
                UserSeeder::class,
                YayasanSeeder::class,
                YayasanAccountSeeder::class,
                ProgramYayasanSeeder::class,
                ActivityYayasanSeeder::class,
                ArticleSeeder::class,
                KategoriDonasiYayasanSeeder::class,
                FaqSeeder::class,
                DiscussionSeeder::class,
                DiscussionDetailSeeder::class
            ]);
        }
    }
}
