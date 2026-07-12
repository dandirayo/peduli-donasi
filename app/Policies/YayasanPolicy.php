<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Yayasan;

class YayasanPolicy
{
    public function update(User $user, Yayasan $yayasan)
    {
        return (int) $yayasan->user_id === (int) $user->id;
    }
}
