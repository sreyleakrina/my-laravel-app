@extends('layouts.app')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Sales Report</h1>

    <div class="bg-white rounded-3xl shadow-xl p-6 overflow-x-auto">
        <table class="min-w-full text-left">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-100">
                    <th class="px-4 py-2">Invoice</th>
                    <th class="px-4 py-2">Customer</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2">Payment</th>
                    <th class="px-4 py-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $sale->invoice_number ?? '-' }}</td>

                    <td class="px-4 py-2">
                        {{ $sale->customer->name ?? 'Guest' }}
                    </td>

                    <td class="px-4 py-2">
                        ${{ number_format($sale->final_total ?? 0, 2) }}
                    </td>

                    <td class="px-4 py-2">
                        {{ ucfirst($sale->payment_type ?? '-') }}
                    </td>

                    <td class="px-4 py-2">
                        {{ optional($sale->created_at)->format('d-M-Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">
                        No sales data found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
