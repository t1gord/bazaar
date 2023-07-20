<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class OrderApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json(false);
        } else {
            $cart_id = (isset($query['cart_id'])) ? $query['cart_id'] : false;
            $user_id = (isset($query['user_id'])) ? $query['user_id'] : false;
            $payment_method_id = (isset($query['payment_method_id'])) ? $query['payment_method_id'] : false;
            $delivery_method_id = (isset($query['delivery_method_id'])) ? $query['delivery_method_id'] : false;

            if (!$cart_id or !$user_id) {
                return response()->json(false);
            }

            $cartItems = Cart::where('cart_id', $cart_id)->where('ordered', false)->get();

            if ($cartItems->isEmpty()) {
                return response()->json('товары из этой корзины уже в заказе');
            }

            foreach ($cartItems as $item) {
                $item->ordered = true;
                $item->save();
            }

            $order = new Order;
            $order->cart_id = $cart_id;
            $order->user_id = $user_id;

            if ($payment_method_id)
                $order->payment_method_id = $payment_method_id;

            if ($delivery_method_id)
                $order->delivery_method_id = $delivery_method_id;

            if (!$payment_method_id or !$delivery_method_id) {
                $order->status_id = 6;
            }

            $order->save();

            $return = new \stdClass();
            $return->order_id = $order->id;

            return $return;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query', false);

        if ($query) {
            $id = (isset($query['id'])) ? $query['id'] : null;

            if ($id) {
                $return = new \stdClass();

                $order = Order::where('id', $id)->with('user', 'status')->first();

                $return->user = collect($order->user);
                $return->status = $order->status->name;
                $return->payment = PaymentMethod::where('id', $order->payment_method_id)->first();

                if ($order->delivery_method_id)
                    $return->delivery = DeliveryMethod::where('id', $order->delivery_method_id)->first();

                $carts = Cart::where('cart_id', $order->cart_id)->with('product')->get();

                foreach ($carts as $id => $cart) {
                    $return->items[$id] = collect($cart->product);
                    $return->items[$id]['quantity'] = $cart->quantity;
                }

                return $return;

            } else {
                return response()->json(false);
            }

        } else {
            return response()->json(false);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): JsonResponse|Collection
    {
        $query = $request->input('query', false);

        if (!$query) {
            return response()->json(false);
        }

        $order_id = (isset($query['order_id'])) ? $query['order_id'] : null;
        $status_id = (isset($query['status_id'])) ? $query['status_id'] : null;
        $payment_method_id = (isset($query['payment_method_id'])) ? $query['payment_method_id'] : null;
        $delivery_method_id = (isset($query['delivery_method_id'])) ? $query['delivery_method_id'] : null;

        if (!$order_id or !$status_id) {
            return response()->json(false);
        }

        $order = Order::where('id', $order_id)->first();
        $order->status_id = $status_id;

        if ($payment_method_id)
            $order->payment_method_id = $payment_method_id;

        if ($delivery_method_id)
            $order->delivery_method_id = $delivery_method_id;

        $order->save();

        return collect($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
