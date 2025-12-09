<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingPayment extends Model
{
    use SoftDeletes;

    protected $fillable = ['booking_id', 'qrcode', 'booked_date', 'paid_date', 'status'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
