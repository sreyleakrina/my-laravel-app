<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() { return view('inventory.suppliers.index',['suppliers'=>Supplier::all()]); }
    public function create() { return view('inventory.suppliers.create'); }
    public function store(Request $request) { Supplier::create($request->all()); return redirect()->route('suppliers.index'); }
    public function edit(Supplier $supplier) { return view('inventory.suppliers.edit',compact('supplier')); }
    public function update(Request $request, Supplier $supplier) { $supplier->update($request->all()); return redirect()->route('suppliers.index'); }
    public function destroy(Supplier $supplier) { $supplier->delete(); return redirect()->route('suppliers.index'); }
}
