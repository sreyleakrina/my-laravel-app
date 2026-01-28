<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index(){
        $products = Product::all(); // can load promotions too
        return view('sales.pos.index', compact('products'));
    }

    public function store(Request $request){
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function() use($request){
            $total = 0;
            foreach($request->items as $item){
                $product = Product::find($item['product_id']);
                if (!$product) {
                    throw new \Exception('Product not found');
                }
                $total += $product->sale_price * $item['qty'];
            }

            $sale = Sale::create([
                'user_id' => $request->user()->id,
                'customer_id' => $request->customer_id ?? null,
                'invoice_number' => $request->invoice_number ?? 'INV-' . time(),
                'total_amount' => $total,
                'discount' => $request->discount ?? 0,
                'tax' => $request->tax ?? 0,
                'final_total' => $total - ($request->discount ?? 0) + ($request->tax ?? 0),
                'payment_type' => $request->payment_type ?? 'cash',
            ]);

            foreach($request->items as $item){
                $product = Product::find($item['product_id']);
                if (!$product) {
                    throw new \Exception('Product not found');
                }
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $product->sale_price,
                    'subtotal' => $item['qty'] * $product->sale_price,
                ]);
                $product->decrement('qty', $item['qty']);
            }
        });
        return redirect()->back()->with('success','Sale completed');
    }
}
