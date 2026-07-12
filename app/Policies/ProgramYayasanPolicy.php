<?php

namespace App\Policies;

use App\Models\ProgramYayasan;
use App\Models\User;

class ProgramYayasanPolicy
{
    public function manage(User $user, ProgramYayasan $programYayasan)
    {
        return (int) optional($programYayasan->yayasan)->user_id === (int) $user->id;
    }
}
