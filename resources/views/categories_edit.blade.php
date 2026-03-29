@extends('layouts.app')

@section('content')
    <h2>Edit Category: {{ $category->name }}</h2>
    <form action="/categories/{{ $category->id }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Category Name:</label>
            <input type="text" name="name" value="{{ $category->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Category</button>
    </form>
@endsection