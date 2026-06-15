<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //

    protected $fillable = [
        'user_id',
        'status',
        'shipping_name',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_zipcode',
        'shipping_country',
        'shipping_phone',
        'subtotal',
        'tax',
        'shipping_cost',
        'total',
        'payment_method',
        'payment_status',
        'order_number',
        'notes',
    ];


    public function user()
    {
        return $this->belongsTo(user::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateUniqueOrderNumber()
    {
        $year = date('y');
        $month = date('m');

        $randomValue = strtoupper(substr(uniqid(), '-6'));

        $orderNumber = "ORD-{$year}-{$month}-{$randomValue}";

        return $orderNumber;
    }

    
}
