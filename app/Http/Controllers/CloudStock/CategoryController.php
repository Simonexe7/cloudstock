<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;use App\Models\Category;use Illuminate\Http\Request;use Illuminate\Validation\Rule;
class CategoryController extends Controller {
 public function index(){$categories=Category::withCount('products')->orderBy('name')->paginate(15);return view('cloudstock.categories.index',compact('categories'));}
 public function create(){return view('cloudstock.categories.form',['category'=>new Category]);}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:255|unique:categories,name','description'=>'nullable|string']);$d['is_active']=$r->boolean('is_active');Category::create($d);return redirect()->route('categories.index')->with('success','Kategori dibuat.');}
 public function edit(Category $category){return view('cloudstock.categories.form',compact('category'));}
 public function update(Request $r,Category $category){$d=$r->validate(['name'=>['required','string','max:255',Rule::unique('categories')->ignore($category->id)],'description'=>'nullable|string']);$d['is_active']=$r->boolean('is_active');$category->update($d);return redirect()->route('categories.index')->with('success','Kategori diperbarui.');}
 public function destroy(Category $category){if($category->products()->exists())return back()->withErrors('Kategori masih digunakan produk.');$category->delete();return back()->with('success','Kategori dihapus.');}
}
