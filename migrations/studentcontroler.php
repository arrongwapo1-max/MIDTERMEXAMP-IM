<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'sku' => 'required|unique:products', 
            'description' => 'nullable', 
            'price' => 'required|numeric|min:0', 
            'cost_price' => 'nullable|numeric|min:0', 
            'stock' => 'required|integer|min:0', 
            'min_stock_level' => 'nullable|integer|min:0', 
            'supplier_name' => 'nullable',
            'supplier_contact' => 'nullable',
        ]);

        $product = Product::create($validate);
        return response()->json($product, 201);
    } 

    public function index(Request $request)
    {
        $products = Product::query() 
            ->when($request->price_min, fn($q) => $q->where('price', '>=', $request->price_min))
            ->when($request->price_max, fn($q) => $q->where('price', '<=', $request->price_max)) 
            ->when($request->stock, fn($q) => $q->where('stock', '>=', $request->stock))
            ->get();
        return response()->json($products); 
    } 

    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) { 
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json($product);
    } 
}
