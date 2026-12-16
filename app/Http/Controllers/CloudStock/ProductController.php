<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;use App\Models\{Category,Product};use Illuminate\Http\Request;use Illuminate\Validation\Rule;
class ProductController extends Controller {
 public function index(){$products=Product::with('category')->orderBy('name')->paginate(15);return view('cloudstock.products.index',compact('products'));}
 public function create(){return view('cloudstock.products.form',['product'=>new Product,'categories'=>Category::where('is_active',true)->get()]);}
 public function store(Request $r){$d=$r->validate(['category_id'=>'nullable|exists:categories,id','sku'=>'required|string|max:80|unique:products,sku','name'=>'required|string|max:255','description'=>'nullable|string','unit'=>'required|string|max:30','minimum_stock'=>'required|numeric|min:0']);$d['is_active']=$r->boolean('is_active');Product::create($d);return redirect()->route('products.index')->with('success','Produk dibuat.');}
 public function edit(Product $product){return view('cloudstock.products.form',['product'=>$product,'categories'=>Category::where('is_active',true)->get()]);}
 public function update(Request $r,Product $product){$d=$r->validate(['category_id'=>'nullable|exists:categories,id','sku'=>['required','string','max:80',Rule::unique('products')->ignore($product->id)],'name'=>'required|string|max:255','description'=>'nullable|string','unit'=>'required|string|max:30','minimum_stock'=>'required|numeric|min:0']);$d['is_active']=$r->boolean('is_active');$product->update($d);return redirect()->route('products.index')->with('success','Produk diperbarui.');}
 public function destroy(Product $product){if($product->inventories()->where('quantity','>',0)->exists())return back()->withErrors('Produk masih memiliki stok.');$product->delete();return back()->with('success','Produk dihapus.');}
}
