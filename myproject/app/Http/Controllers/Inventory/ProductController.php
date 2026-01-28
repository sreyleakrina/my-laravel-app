<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() { return view('inventory.products.index',['products'=>Product::all()]); }
    public function show(Product $product) { return view('inventory.products.show', compact('product')); }
    public function create() { 
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('inventory.products.create', compact('categories', 'suppliers')); 
    }
    public function store(Request $request) { 
        $request->validate([
            'name' => 'required',
            'barcode' => 'required|unique:products',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'qty' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data); 
        return redirect()->route('products.index')->with('success', 'Product created successfully!'); 
    }
    public function edit(Product $product) { 
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('inventory.products.edit', compact('product', 'categories', 'suppliers')); 
    }
    public function update(Request $request, Product $product) { 
        $request->validate([
            'name' => 'required',
            'barcode' => 'required|unique:products,barcode,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'qty' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data); 
        return redirect()->route('products.index')->with('success', 'Product updated successfully!'); 
    }
    public function destroy(Product $product) { $product->delete(); return redirect()->route('products.index'); }
}
