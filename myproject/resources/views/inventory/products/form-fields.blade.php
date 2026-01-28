<div>
    <label>Product Name</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>
</div>

<div>
    <label>Barcode</label>
    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}">
</div>

<div>
    <label>Category</label>
    <select name="category_id" required>
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label>Supplier</label>
    <select name="supplier_id">
        <option value="">Select Supplier</option>
        @foreach($suppliers as $supplier)
            <option value="{{ $supplier->id }}" {{ (old('supplier_id', $product->supplier_id ?? '') == $supplier->id) ? 'selected' : '' }}>
                {{ $supplier->name }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label>Cost Price</label>
    <input type="number" name="cost_price" step="0.01" value="{{ old('cost_price', $product->cost_price ?? '') }}" required>
</div>

<div>
    <label>Sale Price</label>
    <input type="number" name="sale_price" step="0.01" value="{{ old('sale_price', $product->sale_price ?? '') }}" required>
</div>

<div>
    <label>Quantity</label>
    <input type="number" name="qty" value="{{ old('qty', $product->qty ?? '') }}" required>
</div>

<div>
    <label>Image</label>
    <input type="file" name="image">
    @if(isset($product) && $product->image)
        <img src="{{ asset('storage/'.$product->image) }}" width="100">
    @endif
</div>
