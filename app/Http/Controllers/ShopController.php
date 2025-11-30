<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products');

        // Search by product name
        if ($request->search) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        // Filter by category (ID)
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->get();

        // 🔥 Load all categories (REAL categories table)
        $categories = DB::table('categories')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('pages.shop', compact('products', 'categories'));
    }

public function show($id)
{
    $product = DB::table('products')->where('id', $id)->first();

    if (!$product) {
        abort(404);
    }

    // Load REAL category name from categories table
    $category = DB::table('categories')
        ->where('id', $product->category_id)
        ->value('name');

    // Related products
    $related = DB::table('products')
        ->where('id', '!=', $id)
        ->limit(4)
        ->get();

    return view('pages.single', compact('product', 'related', 'category'));
}
}
