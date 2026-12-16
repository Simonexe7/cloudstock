<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;
use App\Models\{Branch,Inventory,Product,StockMovement,StockTransfer};
use Illuminate\Http\Request;
class DashboardController extends Controller {
 public function __invoke(Request $request){
  $u=$request->user();$bid=$u->hasRole('Owner')?$request->integer('branch_id'):$u->branch_id;
  $inv=Inventory::query()->when($bid,fn($q)=>$q->where('branch_id',$bid));
  return view('cloudstock.dashboard',['branchId'=>$bid,'branches'=>$u->hasRole('Owner')?Branch::where('is_active',true)->get():collect(),'productCount'=>Product::where('is_active',true)->count(),'branchCount'=>Branch::where('is_active',true)->count(),'inventoryCount'=>(clone $inv)->count(),'lowStockCount'=>(clone $inv)->join('products','products.id','=','inventories.product_id')->whereColumn('inventories.quantity','<=','products.minimum_stock')->count(),'recentMovements'=>StockMovement::with(['branch','product','user'])->when($bid,fn($q)=>$q->where('branch_id',$bid))->latest('occurred_at')->limit(10)->get(),'pendingTransfers'=>StockTransfer::whereIn('status',['pending','shipped'])->when($bid,fn($q)=>$q->where(fn($x)=>$x->where('from_branch_id',$bid)->orWhere('to_branch_id',$bid)))->count()]);
 }
}
