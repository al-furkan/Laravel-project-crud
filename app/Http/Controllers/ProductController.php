<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'productName'   => 'required|string|max:255',
            'description'   => 'nullable|string',
            'productImage'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('productImage')) {
            $path = $request->file('productImage')->store('products', 'public');
        }

        Product::create([
            'productName'  => $request->productName,
            'description'  => $request->description,
            'productImage' => $path,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'productName'   => 'required|string|max:255',
            'description'   => 'nullable|string',
            'productImage'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('productImage')) {
            $product->productImage = $request->file('productImage')->store('products', 'public');
        }

        $product->update([
            'productName' => $request->productName,
            'description' => $request->description,
            'productImage' => $product->productImage,
        ]);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
