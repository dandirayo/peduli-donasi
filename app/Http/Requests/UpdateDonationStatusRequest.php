<?php

namespace App\Http\Requests;

use App\Models\Donation;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDonationStatusRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        $rules = [
            'donation_id' => ['required', 'exists:donations,id'],
        ];

        $donation = Donation::find($this->input('donation_id'));
        if($donation !== null && $this->isWaitingForResi($donation->status)) {
            $rules['nama_kurir'] = ['required', 'string', 'max:255'];
            $rules['resi_kurir'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    private function isWaitingForResi($status)
    {
        return in_array($status, [
            PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI,
            PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI_LEGACY,
            PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING,
        ], true);
    }
}
