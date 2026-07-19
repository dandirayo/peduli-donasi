<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class YayasanAccountService
{
    public function syncAll(bool $resetPassword = false): int
    {
        $count = 0;

        Yayasan::with('user')->orderBy('id')->get()->each(function (Yayasan $yayasan) use (&$count, $resetPassword) {
            $this->sync($yayasan, $resetPassword);
            $count++;
        });

        return $count;
    }

    public function sync(Yayasan $yayasan, bool $resetPassword = false): User
    {
        $roleId = $this->yayasanRoleId();

        if ($yayasan->user) {
            $yayasan->user->name = $yayasan->name;
            $yayasan->user->role_id = $roleId;

            if ($resetPassword) {
                $yayasan->user->password = Hash::make('yayasan');
            }

            $yayasan->user->save();

            return $yayasan->user;
        }

        $user = User::create([
            'name' => $yayasan->name,
            'email' => $this->availableEmail($yayasan),
            'password' => Hash::make('yayasan'),
            'role_id' => $roleId,
        ]);

        $yayasan->user_id = $user->id;
        $yayasan->save();

        return $user;
    }

    private function yayasanRoleId(): int
    {
        return (int) optional(Role::where('name', 'Staff Yayasan')->first())->id ?: 3;
    }

    private function availableEmail(Yayasan $yayasan): string
    {
        $baseEmail = 'yayasan' . $yayasan->id . '@pedulidonasi.com';

        if (!User::where('email', $baseEmail)->exists()) {
            return $baseEmail;
        }

        $slug = Str::slug($yayasan->name) ?: 'yayasan-' . $yayasan->id;
        $email = $slug . '@pedulidonasi.com';
        $suffix = 1;

        while (User::where('email', $email)->exists()) {
            $email = $slug . '-' . $suffix . '@pedulidonasi.com';
            $suffix++;
        }

        return $email;
    }
}
