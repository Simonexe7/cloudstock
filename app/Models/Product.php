<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $fillable=['category_id','sku','name','description','unit','minimum_stock','is_active'];
 protected function casts(): array{return ['minimum_stock'=>'decimal:2','is_active'=>'boolean'];}
 public function category(){return $this->belongsTo(Category::class);}
 public function inventories(){return $this->hasMany(Inventory::class);}
}
