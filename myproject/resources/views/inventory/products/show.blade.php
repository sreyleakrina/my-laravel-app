@extends('layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Product Details</h1>

    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300' }}" alt="Product Image" class="w-full h-64 object-cover rounded-xl">
            </div>
            <div class="space-y-4">
                <h2 class="text-2xl font-bold">{{ $product->name }}</h2>
                <p><strong>Barcode:</strong> {{ $product->barcode }}</p>
                <p><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                <p><strong>Supplier:</strong> {{ $product->supplier->name ?? 'N/A' }}</p>
                <p><strong>Cost Price:</strong> ${{ $product->cost_price }}</p>
                <p><strong>Sale Price:</strong> ${{ $product->sale_price }}</p>
                <p><strong>Quantity:</strong> {{ $product->qty }}</p>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-xl">Back to Products</a>
            <a href="{{ route('products.edit', $product) }}" class="bg-blue-500 text-white px-4 py-2 rounded-xl">Edit</a>
        </div>
    </div>
</div>
@endsection