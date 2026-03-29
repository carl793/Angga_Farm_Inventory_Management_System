@extends('layouts.app')

@section('content')
    <h1>Welcome to Carl Angga's Farm Inventory Management System</h1>
    <p>manage product categories and track farm supplies efficiently.</p>
    
    <div style="display: flex; gap: 20px; margin-top: 20px;">
        <div style="padding: 20px; background: #27ae60; color: white; border-radius: 8px;">
            <h3>Quick Actions</h3>
            <a href="/products/create" style="color: white; font-weight: bold;">+ Add New Product</a>
        </div>
    </div>
@endsection