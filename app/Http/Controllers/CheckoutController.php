<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW CHECKOUT PAGE
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {

        $user = auth()->user();

    // ❗ PREVENT CHECKOUT IF ADDRESS IS INCOMPLETE
    if (!$user->address_line || !$user->city || !$user->province || !$user->zip) {
        return redirect('/profile')->with('error', 'Please complete your delivery address before checking out.');
    }
        $cartItemIds = $request->items ? explode(',', $request->items) : [];

        if (empty($cartItemIds)) {
            return view('pages.checkout', [
                'selectedItems' => [],
                'total' => 0
            ]);
        }

        // ✔ Get ONLY selected cart items
        $selectedItems = CartItem::where('user_id', auth()->id())
            ->whereIn('id', $cartItemIds)
            ->with('product')
            ->get();

        if ($selectedItems->isEmpty()) {
            return view('pages.checkout', [
                'selectedItems' => [],
                'total' => 0
            ]);
        }

        // Compute total amount
        $total = $selectedItems->sum(function ($item) {
            return $item->product->price * $item->qty;
        });

        return view('pages.checkout', compact('selectedItems', 'total'));
    }



    /*
    |--------------------------------------------------------------------------
    | AFTER PAYPAL PAYMENT SUCCESS
    |--------------------------------------------------------------------------
    */
    public function success(Request $request)
    {
        // ✔ Required: selected cart item IDs
        if (!$request->items) {
            return redirect('/cart')->with('error', 'No items selected.');
        }

        $selectedCartIds = explode(',', $request->items);

        // ✔ Get ONLY selected items
        $items = CartItem::where('user_id', auth()->id())
            ->whereIn('id', $selectedCartIds)
            ->with('product')
            ->get();

        if ($items->isEmpty()) {
            return redirect('/cart')->with('error', 'Selected items not found.');
        }

        // Format order items
        $orderItems = $items->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'name'       => $item->product->name,
                'price'      => $item->product->price,
                'qty'        => $item->qty,
            ];
        });

        // Calculate total
        $total = $items->sum(function ($item) {
            return $item->product->price * $item->qty;
        });

        // ➕ ADD DELIVERY FEE
        $delivery_fee = 15; // $15 delivery

        // ➕ SAVE ORDER (ONLY THIS PART WAS EDITED)
        $order = Order::create([
            'user_id' => auth()->id(),
            'total'   => $total + $delivery_fee,
            'status'  => 'Processing',
            'items'   => json_encode($orderItems),

            // NEW DELIVERY FIELDS
            'delivery_fee'           => $delivery_fee,
            'delivery_address_line'  => auth()->user()->address_line,
            'delivery_city'          => auth()->user()->city,
            'delivery_province'      => auth()->user()->province,
            'delivery_zip'           => auth()->user()->zip,
        ]);

        // Delete ONLY selected items
        CartItem::whereIn('id', $selectedCartIds)->delete();

        // Redirect to processing page with order ID
        return redirect('/checkout/processing?order=' . $order->id);
    }



    /*
    |--------------------------------------------------------------------------
    | FINAL SUCCESS PAGE
    |--------------------------------------------------------------------------
    */
    public function successFinal($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Convert JSON to array
        $order->items = json_decode($order->items, true);

        return view('pages.checkout-success-final', compact('order'));
    }
}
