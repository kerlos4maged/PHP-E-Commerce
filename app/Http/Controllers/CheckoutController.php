<?php

namespace App\Http\Controllers;

use App\base\FaildResponse;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
use App\Http\Requests\Orders\OrderRequest;
use App\Http\Resources\Orders\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{

    public function index()
    {
        $allData = Order::with(['users', 'items'])->paginate(10);

        return OrderResource::collection($allData);
    }

    public function store(OrderRequest $request)
    {
        $validatedData = $request->validated();
        $currentUser = Auth::id();

        $userCart = Cart::where('user_id', $currentUser)->with('product')->get();

        if ($userCart->isEmpty()) {
            return  FaildResponse::response("This user doesn't have a cart yet", 404);
        }

        // 2. Second stock check
        foreach ($userCart as $item) {
            if (!$item->product->inStock($item->quantity)) {
                return FaildResponse::response(
                    "Insufficient stock for {$item->product->name}",
                    422
                );
            }
        }

        // 3. calc subtotal
        $subtotal = $userCart->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // 4. calc tax , shipping
        $tax = round($subtotal * 0.14, 2);
        $shippingCost = 50.00;
        $total = $subtotal + $tax + $shippingCost;

        // 5. transaction
        $order = DB::transaction(function () use ($userCart, $validatedData, $currentUser, $subtotal, $tax, $shippingCost, $total) {
            // create order
            $order = Order::create([
                ...$validatedData,
                'user_id' => $currentUser,
                'order_number' => Order::generateUniqueOrderNumber(),
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'payment_status' => PaymentStatus::Pending,
            ]);

            //  order_items stock
            foreach ($userCart as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->product->price * $item->quantity,
                ]);

                // race condition
                $product = Product::lockForUpdate()->find($item->product_id);
                $product->decrement('stock', $item->quantity);
            }

            // after order created and stock updated, empty the user's cart
            Cart::where('user_id', $currentUser)->delete();

            return $order;
        });

        // 6. response
        return (new OrderResource($order->load('items')))->additional([
            'status' => 'success',
            'message' => 'Order placed successfully',
        ]);
    }


    public function show(Request $request)
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->get()
        ;

        if ($orders === null) {
            return  FaildResponse::response("Current user doesn't have previous orders", 404);
        }

        return OrderResource::collection($orders)->additional([
            'status' => 'success',
            'message' => 'Your order history',
            'User Orders Length' => $orders->count(),
        ]);

    }

}
