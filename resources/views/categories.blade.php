@extends('layouts.app')

@section('content')
    <h2>Category Management</h2>

    <form action="/categories" method="POST" style="margin-bottom: 30px; padding: 15px; border: 1px solid #ddd;">
        @csrf
        <div>
            <label>Category Name:</label>
            <input type="text" name="name" required placeholder="e.g. Fertilizers">
        </div>
        <div>
            <label>Description:</label>
            <textarea name="description" placeholder="Optional details..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save Category</button>
    </form>

    <hr>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->description }}</td>
                <td>
                    <form action="/categories/{{ $cat->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection