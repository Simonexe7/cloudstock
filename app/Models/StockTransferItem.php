<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockTransferItem extends Model {
 protected $fillable=['stock_transfer_id','product_id','quantity','received_quantity'];
 protected function casts(): array{return ['quantity'=>'decimal:2','received_quantity'=>'decimal:2'];}
 public function product(){return $this->belongsTo(Product::class);}
}
