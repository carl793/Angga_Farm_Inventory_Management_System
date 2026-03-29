@extends('layouts.app')

@section('content')
    <h2>Product Inventory List</h2>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Unit</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>₱{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->unit_measure }}</td>
                <td>
                    <form action="/products/{{ $product->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                        <a href="/products/{{ $product->id }}/edit" class="btn btn-primary" style="background: #f39c12;">Edit</a>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection