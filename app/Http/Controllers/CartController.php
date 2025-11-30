<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
public function index()
{
    $items = CartItem::where('user_id', auth()->id() ?? 0)
        ->with('product.category')
        ->get();

    return view('cart.index', compact('items'));
}




    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            $cartItem->qty++;
        } else {
            $cartItem = CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'qty' => 1,
            ]);
        }

        $cartItem->save();

        return back()->with('success', 'Added to cart!');
    }
public function update(Request $request, $id)
{
    // $id is the cart_item ID, NOT product id
    $cartItem = CartItem::where('user_id', auth()->id())
        ->where('id', $id)
        ->firstOrFail();

    $cartItem->qty = $request->qty;
    $cartItem->save();

    return response()->json(['success' => true]);
}


    public function remove($id)
    {
        $item = CartItem::where('user_id', auth()->id())
                        ->where('id', $id)
                        ->first();

        if ($item) {
            $item->delete();
        }

        return redirect('/cart')->with('success', 'Item removed!');
    }
}
