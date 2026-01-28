<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\SaleItem;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $totalProducts = Product::count();
        $stockIn = StockTransaction::where('type', 'in')->sum('qty');
        $stockOut = StockTransaction::where('type', 'out')->sum('qty') + SaleItem::sum('qty');
        $remainingStock = Product::sum('qty');

        return view('reports.Stock.in', compact('products', 'totalProducts', 'stockIn', 'stockOut', 'remainingStock'));
    }

    public function in()
    {
        $products = Product::all();
        $totalProducts = Product::count();
        $stockIn = StockTransaction::where('type', 'in')->sum('qty');
        $stockOut = StockTransaction::where('type', 'out')->sum('qty') + SaleItem::sum('qty');
        $remainingStock = Product::sum('qty');

        return view('reports.Stock.in', compact('products', 'totalProducts', 'stockIn', 'stockOut', 'remainingStock'));
    }

    public function store(Request $request)
    {
        // Validate and store stock (adjust based on your logic)
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        // Update product qty (add to existing stock)
        $product = Product::find($request->product_id);
        $product->qty += $request->qty;
        $product->save();

        // Create stock transaction record
        StockTransaction::create([
            'product_id' => $request->product_id,
            'user_id' => auth()->id(),
            'type' => 'in',
            'qty' => $request->qty,
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('stock.index')->with('success', 'Stock added successfully!');
    }
}