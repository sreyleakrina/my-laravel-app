@extends('layouts.app')
@section('content')
<div class="grid grid-cols-12 gap-6">
    <div class="col-span-8 bg-white p-6 rounded-xl shadow">
        <input type="text" placeholder="ស្កេនបាកូដ ឬស្វែងរកឈ្មោះ..." class="w-full p-3 border rounded-lg mb-4">
        <div class="grid grid-cols-3 gap-4">
            <div class="border p-4 rounded-lg text-center shadow-sm">
                <img src="https://via.placeholder.com/150" class="h-24 mx-auto mb-2">
                <p class="font-semibold text-sm">Rolex Datejust</p>
                <p class="text-blue-600 font-bold">$9,200</p>
                <button class="mt-2 bg-blue-600 text-white px-4 py-1 rounded text-sm">+ បន្ថែម</button>
            </div>
        </div>
    </div>
    <div class="col-span-4 bg-gray-50 p-6 rounded-xl border border-dashed border-gray-300">
        <h3 class="font-bold text-lg mb-4">វិក្កយបត្រ (Invoice)</h3>
        <div class="space-y-3 mb-6">
            <div class="flex justify-between"><span>Rolex x 1</span> <span>$9,200</span></div>
        </div>
        <div class="border-t pt-4 space-y-2">
            <div class="flex justify-between"><span>Subtotal:</span> <span>$9,200</span></div>
            <div class="flex justify-between font-bold text-xl text-red-600"><span>សរុប:</span> <span>$9,200</span></div>
        </div>
        <button class="w-full bg-green-600 text-white py-4 rounded-xl mt-6 font-bold shadow-lg">បង់ប្រាក់ឥឡូវនេះ</button>
    </div>
</div>
@endsection
<!-- Receipt Container -->
<div id="receipt" class="hidden p-4 w-80 bg-white text-black font-mono">
    <div class="text-center">
        <h2 class="font-bold text-xl">ហាងនាឡិកា (Watch Store)</h2>
        <p class="text-xs">អាសយដ្ឋាន: ភ្នំពេញ, កម្ពុជា</p>
        <p class="text-xs">វិក្កយបត្រ #: <span id="receipt-invoice">INV-2023001</span></p>
    </div>
    <hr class="my-2 border-dashed">
    <div id="receipt-items">
        <!-- Items will be added dynamically by JS -->
    </div>
    <hr class="my-2 border-dashed">
    <div class="flex justify-between font-bold">
        <span>សរុបរួម:</span>
        <span id="receipt-total">$0.00</span>
    </div>
    <div class="flex justify-between font-bold">
        <span>Payment Type:</span>
        <span id="receipt-payment">Cash</span>
    </div>
    <div class="text-center mt-4 text-xs">
        <p>អរគុណសម្រាប់ការគាំទ្រ!</p>
    </div>
</div>

<!-- Print Button -->
<button onclick="printReceipt()" class="mt-2 p-2 bg-blue-500 text-white">Print Receipt</button>

<script>
    let cart = [];
    let total = 0;

    function addToCart(id, name, price) {
        cart.push({ id, name, price });
        updateCart();
    }

    function updateCart() {
        const cartElement = document.getElementById('cart-items');
        const totalElement = document.getElementById('total-amount');
        cartElement.innerHTML = '';
        total = 0;

        cart.forEach((item, index) => {
            total += item.price;
            cartElement.innerHTML += `
                <div class="flex justify-between border-b py-2 text-sm">
                    <span>${item.name}</span>
                    <span class="font-bold">$${item.price.toLocaleString()}</span>
                </div>
            `;
        });

        totalElement.innerText = `$${total.toLocaleString()}`;
    }
</script>





