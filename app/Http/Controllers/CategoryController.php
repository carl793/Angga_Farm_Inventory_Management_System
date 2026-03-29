<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ: Show all categories
    public function index() {
        $categories = Category::all();
        return view('categories', ['categories' => $categories]);
    }

    // CREATE: Save new category
    public function store(Request $request) {
        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();
        return back();
    }

    public function edit($id) {
    $category = Category::findOrFail($id);
    return view('categories_edit', compact('category'));
    }

    public function update(Request $request, $id) {
    $category = Category::findOrFail($id);
    $category->update($request->all());
    return redirect('/categories');
    }

    // DELETE: Delete  category
    public function destroy($id) {
        Category::destroy($id);
        return back();
    }
}
