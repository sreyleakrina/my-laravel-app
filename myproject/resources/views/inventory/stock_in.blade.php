@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-gray-900 p-10 rounded-3xl shadow-2xl relative">

    <h2 class="text-3xl font-extrabold text-white mb-6">Stock In</h2>

    <form action="{{ route('stock.in') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        <div>
            <label class="text-gray-300 mb-2 block">Select Product</label>
            <select name="product_id" class="w-full p-4 bg-gray-800 text-white rounded-2xl">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->barcode }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-gray-300 mb-2 block">Quantity</label>
            <input type="number" name="qty" value="1" min="1"
                class="w-full p-4 bg-gray-800 text-white rounded-2xl">
        </div>

        <button type="submit" class="md:col-span-2 bg-gradient-to-r from-blue-500 to-indigo-500 text-white py-4 rounded-2xl shadow hover:scale-105 transition">
            💾 Save Stock
        </button>
    </form>
</div>
@endsection
