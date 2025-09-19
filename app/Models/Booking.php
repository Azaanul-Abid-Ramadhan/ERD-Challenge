<?php

namespace App\Models;

use App\Models\Car;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'car_id',
        'status',
        'booking_date',
    ];

    protected $primaryKey = 'booking_id';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id', 'car_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'booking_id', 'booking_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'booking_id', 'booking_id');
    }
}
