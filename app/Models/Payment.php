<?php

namespace App\Models;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use function Symfony\Component\Clock\now;

class Payment extends Model
{
    //
    protected $fillable = [
        'user_id',
        'order_id',
        'provider',
        'payment_intent_id',
        'amount',
        'currency',
        'status',
        'metadata',
        'completed_at',
    ];

    protected $cast = [
        "metadata" => "array",
        "completed_at" => "datetime",
        "amount" => "decimal:2",
        "provider" => PaymentProvider::class,
        "status" => PaymentStatus::class,
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function markAsCompleted($paymentIntentId, $metadata)
    {
        $this->update([
            'status' => PaymentStatus::Completed,
            'payment_intent_id' => $paymentIntentId,
            'completed_at' => now(),
            'metadata' => array_merge($this->metadata ?? [], $metadata)
        ]);

        $this->order->markAsPaid($paymentIntentId);
    }

    public function markAsfaild($metadata)
    {
        $this->update([
            'status' => PaymentStatus::Failed,
            'metadata' => array_merge($this->metadata ?? [], $metadata)
        ]);

        $this->order->markAsFaild();
    }

    public function isFinal()
    {
        return in_array($this->status, [
            PaymentStatus::Completed,
            PaymentStatus::Failed,
            PaymentStatus::Refunded,
        ]);
    }
}
