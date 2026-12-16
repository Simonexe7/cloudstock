<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockTransfer extends Model {
 protected $fillable=['transfer_number','from_branch_id','to_branch_id','status','created_by','shipped_by','received_by','shipped_at','received_at','notes'];
 protected function casts(): array{return ['shipped_at'=>'datetime','received_at'=>'datetime'];}
 public function fromBranch(){return $this->belongsTo(Branch::class,'from_branch_id');}
 public function toBranch(){return $this->belongsTo(Branch::class,'to_branch_id');}
 public function items(){return $this->hasMany(StockTransferItem::class);}
}
