<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'donation_status_history';

    protected $fillable = [
        'donation_id',
        'status',
        'changed_by',
        'notes'
    ];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
