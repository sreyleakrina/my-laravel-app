<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSales = Schema::hasTable('sales') ? Sale::count() : 0;
        $totalEmployees = Schema::hasTable('employees') ? \App\Models\Employee::count() : 0;
        $totalStock = Product::sum('qty');

        return view('dashboard', compact('totalProducts', 'totalSales', 'totalEmployees', 'totalStock'));
    }
}
