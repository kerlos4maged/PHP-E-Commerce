<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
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
        'transaction_id',
        'paid_at'
    ];

    protected $cast = [
        'status' => OrderStatus::class,
        'payment_status' => PaymentStatus::class,
        'paid_at' => 'datetime'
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


    public function canBeCancelled()
    {
        return in_array(
            $this->status,
            [
                OrderStatus::Pending,
                OrderStatus::Paid
            ]
        );
    }

    public function canAcceptPayment(): bool
    {
        return $this->payment_status === PaymentStatus::Pending ||
            $this->payment_status === PaymentStatus::Failed;
    }

    public function markAsPaid($transaction_id)
    {
        $this->update([
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Completed,
            'tranasction_id' => $transaction_id,
            'paid_at' => now(),
        ]);
    }

    public function markAsFaild()
    {
        $this->update([
            'payment_status' => PaymentStatus::Failed,
        ]);
    }

}
