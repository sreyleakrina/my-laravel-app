<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use DB;

class SaleController extends Controller
{
    public function report()
    {
        // ១. ទាញទិន្នន័យលក់ចុងក្រោយបំផុត (Latest Sales)
        // ប្រើ join ដើម្បីទាញឈ្មោះអ្នកលក់ (Seller Name) ពីតារាង users
        $sales = Sale::leftJoin('users', 'sales.user_id', '=', 'users.id')
            ->select(
                'sales.invoice_number as invoice_no', 
                'users.name as seller_name', 
                'sales.payment_type as payment_method', 
                'sales.final_total'
            )
            ->orderBy('sales.created_at', 'desc')
            ->limit(10) // បង្ហាញតែ ១០ វិក្កយបត្រចុងក្រោយ
            ->get();

        // ២. ទាញទិន្នន័យសរុបប្រចាំខែសម្រាប់ក្រាប (Monthly Sales Chart)
        $monthlySales = Sale::select(
                DB::raw("DATE_FORMAT(created_at, '%b') as month"), // ឧទាហរណ៍៖ Jan, Feb
                DB::raw("SUM(final_total) as total")
            )
            ->groupBy('month')
            ->orderBy('created_at', 'asc')
            ->get();

        // បញ្ជូនទិន្នន័យទៅកាន់ View របាយការណ៍
        return view('reports.sale', compact('sales', 'monthlySales'));
    }
}