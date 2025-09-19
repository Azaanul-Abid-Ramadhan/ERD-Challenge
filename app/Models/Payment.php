<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\OrderDetail;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'payment_method',
    ];

    protected $primaryKey = 'payment_id';


    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'payment_id', 'payment_id');
    }
}
