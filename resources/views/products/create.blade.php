@extends('layouts.app')

@section('content')
    <h2>Add New Farm Product</h2>
    <form action="/products" method="POST">
        @csrf
        <div>
            <label>Select Category:</label>
            <select name="category_id" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Product Name:</label>
            <input type="text" name="product_name" required>
        </div>
        <div>
            <label>SKU:</label>
            <input type="text" name="sku" required placeholder="FARM-001">
        </div>
        <div>
            <label>Unit of Measure:</label>
            <input type="text" name="unit_measure" placeholder="e.g. Sack, Bottle">
        </div>
        <div>
            <label>Unit Price:</label>
            <input type="number" step="0.01" name="price" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Product</button>
    </form>
@endsection