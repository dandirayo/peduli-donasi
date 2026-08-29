<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateDonaturProfileRequest;
use App\Models\User;
use App\Services\KurirSimulatorService;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    private $kurirSimulatorService;

    public function __construct(KurirSimulatorService $kurirSimulatorService)
    {
        $this->kurirSimulatorService = $kurirSimulatorService;
        $this->middleware('auth');
    }

    public function showProfileDonatur(Request $request)
    {
        $userId = $request->user()->id;

        $user = User::with(['donation.yayasan'])->find($userId);
        // We use pagination for donations instead of loading all at once to avoid memory issues if user has many donations
        $donations = \App\Models\Donation::with('yayasan')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);
            
        $donationPoints = \App\Models\Donation::where('user_id', $userId)
            ->where('status', PeduliDonasiConstants::DONASI_STATUS_SELESAI)
            ->count();

        return view('userProfile', [
            'user' => $user,
            'donations' => $donations,
            'donationPoints' => $donationPoints
        ]);
    }

    public function updateProfileDonatur(UpdateDonaturProfileRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PROFILE_DONATUR_UPDATE_GAGAL;

        if($request->user() === null) $retMessage = PeduliDonasiConstants::LOGIN_DAHULU;
        else {
            $validatedData = $request->validated();
            $validatedData['id'] = $request->user()->id;

            $user = User::find($validatedData['id']);
            if($user === null) $retMessage = PeduliDonasiConstants::USER_TIDAK_DITEMUKAN;
            else {
                $otherUserWithSameEmail = User::where([
                    ['email', '=', $validatedData['email']],
                    ['id', '!=', $validatedData['id']]
                ])->first();

                if($otherUserWithSameEmail) $retMessage = PeduliDonasiConstants::PROFILE_DONATUR_UPDATE_GAGAL_EMAIL_USED;
                else {
                    if($request->image === null) $validatedData['image'] = $user->image;
                    else $validatedData['image'] = $request->file('image')->store('profile-images', 'public');

                    $user->name = $validatedData['name'];
                    $user->email = $validatedData['email'];
                    $user->phone = $validatedData['phone'];
                    $user->image = $validatedData['image'];
                    $user->save();

                    $retSuccess = true;
                    $retMessage = PeduliDonasiConstants::PROFILE_DONATUR_UPDATE_BERHASIL;
                }
            }
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $retSuccess = false;
        $retMessage = PeduliDonasiConstants::PASSWORD_LAMA_SALAH;

        $validatedData = $request->validated();

        $user = User::find($request->user()->id);
        if(Hash::check($validatedData['password'], $user->password)) {
            $user->password = Hash::make($validatedData['new_password']);
            $user->save();

            $retSuccess = true;
            $retMessage = PeduliDonasiConstants::PASSWORD_BERHASIL_DIUBAH;
        }

        return [
            'success' => $retSuccess,
            'message' => $retMessage
        ];
    }
}
