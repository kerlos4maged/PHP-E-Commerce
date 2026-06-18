<?php

namespace App\Http\Controllers;

use App\base\FaildResponse;
use App\Enums\PaymentProvider;
use App\Http\Requests\Payment\PaymentRequest;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;

class PaymentController extends Controller
{
    //
    /**
     * Class constructor.
     */
    public function __construct()
    {
        Stripe::setApiKey(config("services.stripe.API_KEY"));
    }

    public function createPayment(PaymentRequest $request, Order $order)
    {
        $validData = $request->validated();

        // check if the order belong to the current user from order model

        if (Auth::id() !== $order->user_id) {
            return FaildResponse::response("UnAuthorized, this order doesn't belong to you", 400);
        }

        // check if order can paid or no
        if ($order->canAcceptPayment()) {
            return FaildResponse::response("This order can't be paid", 400);
        }

        // check correct payment provider

        $provider = PaymentProvider::from($request->input('provider'));

        if ($provider === PaymentProvider::Stripe) {
            return $this->createStripePayment($order);
        } else {
            return FaildResponse::response("You can use stipe", 404);
        }
    }

    protected function createStripePayment(Order $order)
    {

    }
}
