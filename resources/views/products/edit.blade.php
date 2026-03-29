@extends('layouts.app')

@section('content')
    <h2>Edit Product: {{ $product->product_name }}</h2>
    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT') <div>
            <label>Category:</label>
            <select name="category_id">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Product Name:</label>
            <input type="text" name="product_name" value="{{ $product->product_name }}">
        </div>

        <div>
            <label>SKU:</label>
            <input type="text" name="sku" value="{{ $product->sku }}" required>
        </div>

        <div>
            <label>Unit Measure:</label>
            <input type="text" name="unit_measure" value="{{ $product->unit_measure }}">
        </div>

        <div>
            <label>Price:</label>
            <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="/products" class="btn" style="background: #95a5a6; color: white; text-decoration: none;">
        Cancel </a>
    </form>
@endsection