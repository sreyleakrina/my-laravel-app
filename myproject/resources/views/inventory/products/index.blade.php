@extends('layouts.app')

@section('content')
<div class="p-6 max-w-6xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Products</h1>

    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-600 transition mb-4 inline-block">
        ➕ Add Product
    </a>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-2xl shadow-xl p-4 hover:scale-105 transition">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/150' }}" class="w-full h-40 object-cover rounded-xl mb-4">
            <h2 class="font-bold text-lg">{{ $product->name }}</h2>
            <p class="text-gray-500">Barcode: {{ $product->barcode }}</p>
            <p class="text-blue-600 font-semibold">${{ $product->sale_price }}</p>
            <div class="mt-3 flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">Edit</a>
                <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
