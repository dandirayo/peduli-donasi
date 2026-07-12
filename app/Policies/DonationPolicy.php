<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function update(User $user, Donation $donation)
    {
        return (int) $donation->user_id === (int) $user->id;
    }
}
