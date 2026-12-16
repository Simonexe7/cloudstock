<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;
use App\Models\{Branch,Inventory,Product,StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class InventoryController extends Controller {
 public function index(Request $r){
  $u=$r->user();$bid=$u->hasRole('Owner')?$r->integer('branch_id'):$u->branch_id;
  $items=Inventory::with(['branch','product.category'])->when($bid,fn($q)=>$q->where('branch_id',$bid))->when($r->filled('search'),fn($q)=>$q->whereHas('product',fn($p)=>$p->where('name','ilike','%'.$r->search.'%')->orWhere('sku','ilike','%'.$r->search.'%')))->paginate(20)->withQueryString();
  return view('cloudstock.inventory.index',['inventories'=>$items,'branches'=>$u->hasRole('Owner')?Branch::where('is_active',true)->get():collect(),'branchId'=>$bid,'products'=>Product::where('is_active',true)->orderBy('name')->get()]);
 }
 public function adjust(Request $r){
  $d=$r->validate(['branch_id'=>'required|exists:branches,id','product_id'=>'required|exists:products,id','type'=>'required|in:in,out','quantity'=>'required|numeric|gt:0','notes'=>'nullable|string|max:2000']);$u=$r->user();
  if(!$u->hasRole('Owner')&&(int)$u->branch_id!==(int)$d['branch_id'])abort(403);
  DB::transaction(function()use($d,$u){$i=Inventory::firstOrCreate(['branch_id'=>$d['branch_id'],'product_id'=>$d['product_id']],['quantity'=>0]);$i=Inventory::whereKey($i->id)->lockForUpdate()->first();$n=(float)$d['quantity'];if($d['type']==='out'&&(float)$i->quantity<$n)throw ValidationException::withMessages(['quantity'=>'Stok tidak mencukupi.']);$i->quantity=$d['type']==='in'?(float)$i->quantity+$n:(float)$i->quantity-$n;$i->save();StockMovement::create(['branch_id'=>$d['branch_id'],'product_id'=>$d['product_id'],'user_id'=>$u->id,'type'=>$d['type'],'quantity'=>$n,'reference'=>'MANUAL-'.now()->format('YmdHis'),'notes'=>$d['notes']??null,'occurred_at'=>now()]);});
  return back()->with('success','Stok berhasil diperbarui.');
 }
}
