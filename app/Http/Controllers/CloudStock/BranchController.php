<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class BranchController extends Controller {
 public function index(){ $branches=Branch::withCount('users')->orderBy('name')->paginate(15);return view('cloudstock.branches.index',compact('branches')); }
 public function create(){return view('cloudstock.branches.form',['branch'=>new Branch]);}
 public function store(Request $r){$d=$r->validate(['code'=>'required|string|max:30|unique:branches,code','name'=>'required|string|max:255','address'=>'nullable|string','phone'=>'nullable|string|max:40']);$d['is_active']=$r->boolean('is_active');Branch::create($d);return redirect()->route('branches.index')->with('success','Cabang dibuat.');}
 public function edit(Branch $branch){return view('cloudstock.branches.form',compact('branch'));}
 public function update(Request $r,Branch $branch){$d=$r->validate(['code'=>['required','string','max:30',Rule::unique('branches')->ignore($branch->id)],'name'=>'required|string|max:255','address'=>'nullable|string','phone'=>'nullable|string|max:40']);$d['is_active']=$r->boolean('is_active');$branch->update($d);return redirect()->route('branches.index')->with('success','Cabang diperbarui.');}
 public function destroy(Branch $branch){if($branch->users()->exists()||$branch->inventories()->exists())return back()->withErrors('Cabang masih digunakan.');$branch->delete();return back()->with('success','Cabang dihapus.');}
}
