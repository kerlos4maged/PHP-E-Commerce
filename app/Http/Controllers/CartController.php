<?php

namespace App\Http\Controllers;

use App\base\FaildResponse;
use App\Http\Requests\Cart\CartRequest;
use App\Http\Resources\cart\CartResource;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartItems = Cart::with(['product', 'user'])->paginate(10);

        return CartResource::collection($cartItems)->additional([
            "Status" => "Success",
            "Message" => "This is All Carts for All Users."
        ]);

    }

    public function store(CartRequest $request)
    {
        $validatedData = $request->validated();

        $product = Product::find($validatedData['product_id']);

        if (!$product) {
            return (new FaildResponse("Product not found", 404))->response();
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $validatedData['product_id'])
            ->first();

        $newQuantity = ($cart ? $cart->quantity : 0) + ($validatedData['quantity'] ?? 1);

        if (!$product->inStock($newQuantity)) {
            return (new FaildResponse("Product quantity more than stock", 422))->response();
        }

        if ($cart) {
            $cart->quantity = $newQuantity;
            $cart->save();
            $cart->load('product');

            return (new CartResource($cart))->additional([
                'status' => 'success',
                'message' => 'Quantity updated in cart',
            ]);
        }

        $cart = Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $validatedData['product_id'],
            'quantity' => $validatedData['quantity'] ?? 1,
        ]);

        $cart->load('product');

        return (new CartResource($cart))->additional([
            'status' => 'success',
            'message' => 'Product added to cart successfully',
        ]);
    }


    public function show()
    {
        $cart = Cart::where('user_id', Auth::id())->with('product')->get();

        if (!$cart) {
            return (new FaildResponse(
                "user haven't a cart",
                400
            ))->response();
        }

        $totalOfAllProducts = $cart->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $totalFormatted = number_format($totalOfAllProducts, 2, '.', '');

        return CartResource::collection($cart)->additional([
            "status" => "success",
            "message" => "user " . Auth::user()->name . " Cart",
            "Cart Total" => $totalFormatted
        ]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->with('product')
            ->first();

        if (!$cart) {
            return (new FaildResponse("This product doesn't exist in your cart", 404))->response();
        }

        if (!$cart->product->inStock($request->quantity)) {
            return (new FaildResponse("Insufficient stock", 422))->response();
        }

        $cart->quantity = $request->quantity;
        $cart->save();

        return (new CartResource($cart))->additional([
            'status' => 'success',
            'message' => 'Quantity updated',
        ]);
    }


    public function destroy($id)
    {
        //
        $cart = Cart::where('user_id', Auth::id())->with('product')->where('product_id', $id)->first();

        if (!$cart) {
            return (new FaildResponse("This product id doesn't exists", 404))->response();
        }

        $cart->delete();

        return response()->json([
            "Status" => "Success",
            "Message" => "Delete All Product Quantity"
        ]);
    }

    public function clearAllCart()
    {
        $cart = Cart::where('user_id', Auth::id())->delete();

        if ($cart === 0) {
            return (new FaildResponse("This user doesn't have cart", 404))->response();
        }

        return
            response()->json([
                "Status" => "Success",
                "Message" => "Cart cleared successfully",
            ]);

    }
}
