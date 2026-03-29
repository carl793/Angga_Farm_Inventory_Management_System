<nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
    
    <a href="/categories" class="{{ request()->is('categories*') ? 'active' : '' }}">Add Categories</a>

    <a href="/products/create" class="{{ request()->is('products/create') ? 'active' : '' }}">Add Product</a>
    
    <a href="/products" class="{{ request()->is('products') ? 'active' : '' }}">View Products</a>
    
</nav>