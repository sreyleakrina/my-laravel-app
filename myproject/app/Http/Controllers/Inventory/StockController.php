<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function stockIn(Request $request){
        Product::find($request->product_id)->increment('qty',$request->qty);
        return redirect()->back()->with('success','Stock In successful');
    }

    public function stockOut(Request $request){
        Product::find($request->product_id)->decrement('qty',$request->qty);
        return redirect()->back()->with('success','Stock Out successful');
    }

    public function broken(Request $request){
        Product::find($request->product_id)->decrement('qty',$request->qty);
        return redirect()->back()->with('success','Broken item recorded');
    }

    public function transfer(Request $request){
        Product::find($request->product_id)->decrement($request->qty);
        // For transfer to another branch: add logic
        return redirect()->back()->with('success','Transfer completed');
    }
}
