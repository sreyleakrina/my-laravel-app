@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Products -->
        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 text-white rounded-3xl shadow-xl p-6 hover:scale-105 transition">
            <p class="text-sm opacity-80">Products</p>
            <h2 class="text-3xl font-extrabold mt-2">{{ \App\Models\Product::count() }}</h2>
        </div>
        <!-- Sales -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-500 text-white rounded-3xl shadow-xl p-6 hover:scale-105 transition">
            <p class="text-sm opacity-80">Sales</p>
            <h2 class="text-3xl font-extrabold mt-2">{{ \App\Models\Sale::count() }}</h2>
        </div>
        <!-- Employees -->
        <div class="bg-gradient-to-br from-purple-500 to-fuchsia-500 text-white rounded-3xl shadow-xl p-6 hover:scale-105 transition">
            <p class="text-sm opacity-80">Employees</p>
            <h2 class="text-3xl font-extrabold mt-2">{{ \App\Models\Employee::count() }}</h2>
        </div>
        <!-- Stock -->
        <div class="bg-gradient-to-br from-red-500 to-pink-500 text-white rounded-3xl shadow-xl p-6 hover:scale-105 transition">
            <p class="text-sm opacity-80">Stock</p>
            <h2 class="text-3xl font-extrabold mt-2">{{ \App\Models\Product::sum('qty') }}</h2>
        </div>
    </div>
</div>
@endsection
