<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ = Show all products
    public function index() {
        $products = Product::with('category')->get();
        return view('products.index', ['products' => $products]);
    }

    // CREATE: Show form to add product (Passes categories for the dropdown)
    public function create() {
        $categories = Category::all();
        return view('products.create', ['categories' => $categories]);
    }

    // CREATE: Save new prod
    public function store(Request $request) {
        $product = new Product();
        $product->category_id = $request->category_id;
        $product->product_name = $request->product_name;
        $product->sku = $request->sku;
        $product->unit_measure = $request->unit_measure;
        $product->price = $request->price;
        $product->save();
        
        return redirect('/products');

    // Edit record 
    }
    public function edit($id) {
    $product = Product::findOrFail($id);
    $categories = Category::all(); // Need this for the dropdown
    return view('products.edit', compact('product', 'categories'));
    }

    // Save changes
    public function update(Request $request, $id) {
    $product = Product::findOrFail($id);
    $product->update($request->all()); // Mass updates based on form names
    return redirect('/products')->with('success', 'Product updated!');
    }
    
    // DELETE
    public function destroy($id) {
        Product::destroy($id);
        return back();
    }
}
