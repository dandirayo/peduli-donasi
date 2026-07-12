<?php

namespace App\Policies;

use App\Models\ActivityYayasan;
use App\Models\User;

class ActivityYayasanPolicy
{
    public function manage(User $user, ActivityYayasan $activityYayasan)
    {
        return (int) optional($activityYayasan->yayasan)->user_id === (int) $user->id;
    }
}
