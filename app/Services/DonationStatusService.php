<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DonationStatusService
{
    public const STATE_WAITING_RESI = 'waiting_for_resi';
    public const STATE_COURIER_PENDING = 'courier_pending';
    public const STATE_WAITING_PICKUP = 'waiting_pickup';
    public const STATE_IN_TRANSIT = 'in_transit';
    public const STATE_COMPLETED = 'completed';
    public const STATE_CANCELLED = 'cancelled';

    protected $allowedTransitions = [
        self::STATE_WAITING_RESI => [self::STATE_COURIER_PENDING, self::STATE_WAITING_PICKUP, self::STATE_CANCELLED],
        self::STATE_COURIER_PENDING => [self::STATE_WAITING_PICKUP, self::STATE_CANCELLED],
        self::STATE_WAITING_PICKUP => [self::STATE_IN_TRANSIT, self::STATE_CANCELLED],
        self::STATE_IN_TRANSIT => [self::STATE_COMPLETED],
        self::STATE_COMPLETED => [],
        self::STATE_CANCELLED => [],
    ];

    public function transition(Donation $donation, string $newState, $user_id = null, string $notes = '')
    {
        // Legacy mapping for existing database data
        $currentState = $this->mapLegacyStatus($donation->status);
        $mappedNewState = $this->mapLegacyStatus($newState);

        if (!in_array($mappedNewState, $this->allowedTransitions[$currentState] ?? [])) {
            if ($currentState === $mappedNewState) {
                // Idempotent
                return;
            }
            Log::warning("Invalid state transition from {$currentState} to {$mappedNewState}");
            throw new \Exception("Transisi status dari {$currentState} ke {$mappedNewState} tidak diizinkan.");
        }

        DB::transaction(function () use ($donation, $newState, $user_id, $notes, $mappedNewState) {
            $donation->status = $newState;
            
            if ($mappedNewState === self::STATE_COMPLETED) {
                $donation->received_at = now();
            }
            
            $donation->save();

            DB::table('donation_status_history')->insert([
                'donation_id' => $donation->id,
                'status' => $newState,
                'changed_by' => $user_id,
                'notes' => $notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function mapLegacyStatus(string $status)
    {
        $map = [
            'Menunggu Resi' => self::STATE_WAITING_RESI,
            'Menunggu Ressi' => self::STATE_WAITING_RESI,
            'Kurir Belum Tersinkronisasi' => self::STATE_COURIER_PENDING,
            'Menunggu Pickup' => self::STATE_WAITING_PICKUP,
            'Sedang Dalam Pengiriman' => self::STATE_IN_TRANSIT,
            'Sedang Dikirim oleh Kurir' => self::STATE_IN_TRANSIT,
            'Sudah Sampai Tujuan' => self::STATE_COMPLETED,
            'Pengiriman Selesai' => self::STATE_COMPLETED,
            'Donasi Selesai' => self::STATE_COMPLETED,
        ];

        return $map[$status] ?? $status; // Return mapped or self if already standard
    }
}
