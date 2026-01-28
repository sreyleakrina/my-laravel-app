<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;
use DB;

class StockController extends Controller
{
    public function storeStockIn(Request $request)
    {
        // កូដនេះធានាថា បើមានកំហុសវានឹងមិនកាត់ស្តុកឡើយ (Database Transaction)
        DB::transaction(function () use ($request) {
            // 1. បង្កើតទិន្នន័យក្នុងតារាង stock_transactions 
            StockTransaction::create([
                'product_id' => $request->product_id,
                'user_id' => auth()->id(),
                'supplier_id' => $request->supplier_id, // 
                'type' => 'in', // 
                'qty' => $request->qty,
                'date' => now(),
            ]);

            // 2. បច្ចុប្បន្នភាពចំនួនក្នុងស្តុក (Update qty in products) 
            $product = Product::find($request->product_id);
            $product->increment('qty', $request->qty);
        });

        return back()->with('success', 'នាំចូលនាឡិកាថ្មីជោគជ័យ!');
    }
}
