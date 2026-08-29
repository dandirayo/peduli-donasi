<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin {--email= : The email for the admin user} {--password= : The password for the admin user}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a secure admin user for production environment';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->option('email');
        if (!$email) {
            $email = $this->ask('Enter admin email');
        }

        $password = $this->option('password');
        if (!$password) {
            $password = $this->secret('Enter admin password (min 12 characters)');
        }

        if (strlen($password) < 12) {
            $this->error('Password must be at least 12 characters.');
            return 1;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('User with this email already exists.');
            return 1;
        }

        $user = User::create([
            'name' => 'Administrator',
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => 1,
        ]);

        $this->info('Admin user created successfully.');
        return 0;
    }
}
