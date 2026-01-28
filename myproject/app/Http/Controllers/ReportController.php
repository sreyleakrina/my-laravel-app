<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class ReportController extends Controller
{
    public function sales()
    {
        $sales = Sale::with('customer')->get();

        return view('reports.sales', compact('sales'));
    }

    public function stock()
    {
        return view('reports.stock');
    }

    public function transactions()
    {
        return view('reports.transactions');
    }
}
