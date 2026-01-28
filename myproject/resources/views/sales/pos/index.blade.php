@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">🛒 POS System</h1>

        <input id="searchInput" type="text" placeholder="Search product..."
            class="border rounded-xl px-4 py-2 w-64 focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <!-- Product Grid -->
        <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="productGrid">

            @foreach($products as $product)
            <div class="product-card bg-white rounded-2xl shadow hover:shadow-lg transition p-4"
                 data-name="{{ strtolower($product->name) }}">

                <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300' }}"
                     class="w-full h-40 object-cover rounded-xl mb-3">

                <h2 class="font-bold">{{ $product->name }}</h2>
                <p class="text-sm text-gray-500">{{ $product->barcode }}</p>

                <div class="flex justify-between items-center mt-2">
                    <span class="font-bold text-indigo-600">${{ $product->sale_price }}</span>

                    <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->sale_price }})"
                        class="bg-blue-500 text-white px-3 py-1 rounded-xl text-sm hover:bg-blue-600">
                        ➕ Add
                    </button>
                </div>
            </div>
            @endforeach

        </div>

        <!-- Cart -->
        <div class="bg-white rounded-2xl shadow p-4">

            <h2 class="font-bold text-lg mb-3">🧾 Cart</h2>

            <div id="cartItems" class="space-y-3"></div>

            <hr class="my-4">

            <div class="flex justify-between font-bold text-lg">
                <span>Total:</span>
                <span id="cartTotal">$0</span>
            </div>

             <button type="submit"
                        class="flex-1 bg-gradient-to-r from-indigo-500 to-blue-500 text-white py-2 rounded-xl shadow hover:opacity-90 transition">
                        💵 Checkout
                    </button>

        </div>

    </div>
</div>

<script>
let cart = [];

function addToCart(id, name, price){
    const existing = cart.find(i => i.id === id);

    if(existing){
        existing.qty++;
    } else {
        cart.push({id, name, price, qty:1});
    }

    renderCart();
}

function renderCart(){
    const cartDiv = document.getElementById('cartItems');
    const totalSpan = document.getElementById('cartTotal');

    cartDiv.innerHTML = '';
    let total = 0;

    cart.forEach((item, index)=>{
        total += item.price * item.qty;

        cartDiv.innerHTML += `
            <div class="flex justify-between items-center border-b pb-2">
                <div>
                    <p class="font-semibold">${item.name}</p>
                    <p class="text-sm text-gray-500">$${item.price} x ${item.qty}</p>
                </div>
                <button onclick="removeItem(${index})" class="text-red-500">✖</button>
            </div>
        `;
    });

    totalSpan.innerText = '$' + total.toFixed(2);
}

function removeItem(index){
    cart.splice(index,1);
    renderCart();
}

// Search product
document.getElementById('searchInput').addEventListener('input', function(){
    const value = this.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card=>{
        const name = card.dataset.name;
        card.style.display = name.includes(value) ? 'block' : 'none';
    });
});
</script>
@endsection
