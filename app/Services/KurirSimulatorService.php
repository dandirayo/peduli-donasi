<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KurirSimulatorService
{
    public function createShipment(Donation $donation, Yayasan $yayasan)
    {
        $kurirUrl = $this->baseUrl();

        if($kurirUrl === '') {
            return [
                'success' => false,
                'message' => 'Kurir Simulator belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::timeout(5)->retry(2, 200)->post($kurirUrl . '/api/resi', [
                'nama_pengirim' => $donation->nama_pengirim,
                'alamat_pengirim' => $donation->alamat_pengirim,
                'nama_penerima' => $yayasan->name,
                'alamat_penerima' => $yayasan->address,
            ]);

            $responseObj = $response->object();

            if($response->successful() && isset($responseObj->data->resi, $responseObj->data->status)) {
                return [
                    'success' => true,
                    'resi' => $responseObj->data->resi,
                    'status' => $responseObj->data->status,
                    'nama_kurir' => 'Kurir Simulator',
                ];
            }

            Log::warning('Kurir Simulator gagal membuat resi donasi.', [
                'donation_id' => $donation->id,
                'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Kurir Simulator tidak dapat dihubungi saat membuat donasi.', [
                'donation_id' => $donation->id,
                'message' => $e->getMessage(),
            ]);
        }

        return [
            'success' => false,
            'message' => 'Kurir Simulator belum dapat membuat resi.',
        ];
    }

    public function getShipmentStatus($resi)
    {
        if(empty($resi)) {
            return '';
        }

        $kurirUrl = $this->baseUrl();
        if($kurirUrl === '') {
            return '';
        }

        try {
            $response = Http::timeout(5)->retry(2, 200)->get($kurirUrl . '/api/resi/' . $resi);

            if(!$response->successful()) {
                Log::warning('Gagal mengambil status resi dari Kurir Simulator.', [
                    'resi' => $resi,
                    'status' => $response->status(),
                ]);

                return '';
            }

            $responseObj = $response->object();

            if(isset($responseObj->data->status)) {
                return $responseObj->data->status;
            }
        } catch (\Throwable $e) {
            Log::warning('Kurir Simulator tidak dapat dihubungi saat mengambil status resi.', [
                'resi' => $resi,
                'message' => $e->getMessage(),
            ]);
        }

        return '';
    }

    public function syncDonationStatus(Donation $donation)
    {
        $newStatus = $this->getShipmentStatus($donation->resi_kurir);

        if($newStatus === '') {
            return false;
        }

        $donation->status = $newStatus === PeduliDonasiConstants::STATUS_PENGIRIMAN_SELESAI
            ? PeduliDonasiConstants::DONASI_STATUS_SELESAI
            : $newStatus;

        return $donation->save();
    }

    private function baseUrl()
    {
        return rtrim((string) config('app.kurir_sim_url'), '/');
    }
}
