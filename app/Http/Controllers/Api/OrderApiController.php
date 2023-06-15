<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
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
    public function store(Request $request): false|\stdClass
    {
        $query = $request->request->get('query');

        if (!$query) {
            return false;
        } else {
            $cart_id = (isset($query['cart_id'])) ? $query['cart_id'] : null;
            $user_id = (isset($query['user_id'])) ? $query['user_id'] : null;

            if (!$cart_id or !$user_id) {
                return false;
            }

            $order = new Order;
            $order->cart_id = $cart_id;
            $order->user_id = $user_id;
            $order->save();

            $return = new \stdClass();
            $return->order_id = $order->id;

            return $return;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request): false|\stdClass
    {
        $query = $request->request->get('query');

        if($query) {
            $id = (isset($query['id'])) ? $query['id'] : null;

            if ($id) {
                $return = new \stdClass();

                $order = Order::where('id', $id)->with('user', 'status')->first();

                $return->user = collect($order->user);
                $return->status = $order->status->name;

                $carts = Cart::where('cart_id', $order->cart_id)->with('product')->get();

                foreach ($carts as $id => $cart) {
                    $return->items[$id] = collect($cart->product);
                    $return->items[$id]['quantity'] = $cart->quantity;
                }

                return $return;

            } else {
                return false;
            }

        } else {
            return false;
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
    public function update(Request $request): false|Collection
    {
        $query = $request->request->get('query');

        if (!$query) {
            return false;
        }

        $order_id = (isset($query['order_id'])) ? $query['order_id'] : null;
        $status_id = (isset($query['status_id'])) ? $query['status_id'] : null;

        if(!$order_id or !$status_id) {
            return false;
        }

        $order  = Order::where('id', $order_id)->first();
        $order->status_id = $status_id;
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
