<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order updated.');
    }

    // ⭐⭐⭐ ADDED METHOD (DO NOT REMOVE ANYTHING ABOVE) ⭐⭐⭐
public function view($id)
{
    $order = Order::with('user')->findOrFail($id);

    // Decode JSON items safely
    $items = json_decode($order->items, true) ?? [];

    // Loop through items and add missing product descriptions
    foreach ($items as $key => $item) {

        // If description is missing, fetch from Product table
        if (!isset($item['description'])) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $items[$key]['description'] = $product->description;
            } else {
                $items[$key]['description'] = "No description available.";
            }
        }
    }

    // Reassign updated items
    $order->items = $items;

    // Fix subtotal
    if (!$order->subtotal || $order->subtotal == 0) {
        $order->subtotal = array_sum(
            array_map(fn($i) => $i['price'] * $i['qty'], $items)
        );
    }

    // Fix delivery fee
    if (!$order->delivery_fee || $order->delivery_fee == 0) {
        $order->delivery_fee = 15;
    }

    // Fix total
    if (!$order->total || $order->total == 0) {
        $order->total = $order->subtotal + $order->delivery_fee;
    }

    return view('admin.orders.view', compact('order'));
}




}
