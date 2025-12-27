<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display product page
     */
    public function index()
    {
        // Ambil semua data product
        $products = Product::all();

        // Tampilkan ke view resources/views/product.blade.php
        return view('product', compact('products'));
    }

    /**
     * Store new product
     */
    public function store(Request $request)
    {
        $request->validate([
            'kol_id'       => 'required|exists:users,id',
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric',
            'category'     => 'required|string|max:100',
            'status'       => 'required|in:available,unavailable',
        ]);

        Product::create([
            'kol_id'       => $request->kol_id,
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'category'     => $request->category,
            'status'       => $request->status,
        ]);

        return redirect()->route('product')->with('success', 'Product berhasil ditambahkan');
    }

    /**
     * Show product detail
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product', compact('product'));
    }

    /**
     * Update product
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric',
            'category'     => 'required|string|max:100',
            'status'       => 'required|in:available,unavailable',
        ]);

        $product->update($request->all());

        return redirect()->route('product')->with('success', 'Product berhasil diperbarui');
    }

    /**
     * Delete product
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('product')->with('success', 'Product berhasil dihapus');
    }
}