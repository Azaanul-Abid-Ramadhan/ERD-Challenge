<?php

namespace App\Models;

use App\Models\User;
use App\Models\Booking;
use App\Models\OrderDetail;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'user_id',
        'plate_number',
        'brand',
        'color',
    ];

    protected $primaryKey = 'car_id';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'car_id', 'car_id');
    }

        public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'car_id', 'car_id');
    }


}
