<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CartItem;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Decode JSON to array
        $order->items = json_decode($order->items, true);

        return view('pages.order-details', compact('order'));
    }

public function storeAfterPayment()
{
    $items = CartItem::where('user_id', auth()->id())
        ->with('product')
        ->get();

    if ($items->isEmpty()) {
        return redirect('/cart')->with('error', 'Your cart is empty.');
    }

    // Build order items (correct format)
// Build order items
$orderItems = $items->map(fn ($item) => [
    'product_id' => $item->product_id,
    'name'       => $item->product->name,
    'description'=> $item->product->description,   // ⭐ ADDED
    'price'      => $item->product->price,
    'qty'        => $item->qty,
])->toArray();

    $subtotal = $items->sum(fn ($item) => $item->product->price * $item->qty);

    $delivery_fee = 15; // same as checkout
    $total = $subtotal + $delivery_fee;

    // Create Order (do NOT encode JSON!)
    $order = Order::create([
        'user_id' => auth()->id(),
        'subtotal' => $subtotal,
        'delivery_fee' => $delivery_fee,
        'total' => $total,
        'status' => 'Processing',
        'items' => $orderItems  // ⭐ FIXED
    ]);

    // Clear cart
    CartItem::where('user_id', auth()->id())->delete();

    return redirect('/checkout/processing?order=' . $order->id);
}


    /* -----------------------------------------------------
     |  CANCEL ORDER FUNCTION (NEW)
     ----------------------------------------------------- */
    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Allow cancel ONLY if still processing
        if ($order->status !== 'Processing') {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        $order->status = 'Cancelled';
        $order->save();

        return back()->with('success', 'Your order has been cancelled.');
    }
}
