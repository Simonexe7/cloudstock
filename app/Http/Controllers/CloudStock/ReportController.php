<?php
namespace App\Http\Controllers\CloudStock;
use App\Http\Controllers\Controller;use App\Models\{Branch,Inventory,StockMovement};use Illuminate\Http\Request;
class ReportController extends Controller {
 public function index(Request $r){$u=$r->user();$bid=$u->hasRole('Owner')?$r->integer('branch_id'):$u->branch_id;
 $inventories=Inventory::with(['branch','product'])->when($bid,fn($q)=>$q->where('branch_id',$bid))->paginate(25)->withQueryString();
 $movements=StockMovement::with(['branch','product','user'])->when($bid,fn($q)=>$q->where('branch_id',$bid))->when($r->filled('from'),fn($q)=>$q->whereDate('occurred_at','>=',$r->input('from')))->when($r->filled('to'),fn($q)=>$q->whereDate('occurred_at','<=',$r->input('to')))->latest('occurred_at')->paginate(20,['*'],'movements_page')->withQueryString();
 return view('cloudstock.reports.index',['inventories'=>$inventories,'movements'=>$movements,'branchId'=>$bid,'branches'=>$u->hasRole('Owner')?Branch::where('is_active',true)->get():collect()]);}
}
