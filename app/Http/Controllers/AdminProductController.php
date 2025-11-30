<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "description" => "required",
            "price" => "required|numeric",
            "stock" => "required|numeric",
            "category_id" => "required",
            "image" => "required|image"
        ]);

        // ✔ Correct: store inside storage/app/public/products
        // ✔ Saves "products/xxx.png" in DB (not "storage/products/...")
        $imagePath = $request->image->store('products', 'public');

        Product::create([
            "name" => $request->name,
            "description" => $request->description,
            "price" => $request->price,
            "stock" => $request->stock,
            "category_id" => $request->category_id,
            "image" => $imagePath, 
        ]);

        return redirect('/admin/products')->with('success', 'Product created!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            "name" => "required",
            "description" => "required",
            "price" => "required|numeric",
            "stock" => "required|numeric",
            "category_id" => "required",
            "image" => "nullable|image"
        ]);

        if ($request->hasFile('image')) {
            // ✔ Correct: saves only "products/xxxx.png"
            $data['image'] = $request->image->store('products', 'public');
        }

        $product->update($data);

        return redirect('/admin/products')->with('success', 'Product updated!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return back()->with('success', 'Product deleted!');
    }
}
