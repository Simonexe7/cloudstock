<?php
namespace Database\Seeders;
use App\Models\{Branch,Category,Product,Inventory,StockMovement,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
class CloudStockSeeder extends Seeder {
 public function run():void{
  app(PermissionRegistrar::class)->forgetCachedPermissions();
  foreach(['Owner','Admin','Staff'] as $r)Role::firstOrCreate(['name'=>$r,'guard_name'=>'web']);
  $b=Branch::firstOrCreate(['code'=>'PUSAT'],['name'=>'Cabang Pusat','address'=>'Alamat cabang utama','is_active'=>true]);
  foreach([['owner@cloudstock.test','CloudStock Owner','Owner'],['admin@cloudstock.test','CloudStock Admin','Admin'],['staff@cloudstock.test','CloudStock Staff','Staff']] as [$email,$name,$role]){
   $u=User::firstOrCreate(['email'=>$email],['name'=>$name,'password'=>Hash::make('password'),'branch_id'=>$b->id,'is_active'=>true]);$u->assignRole($role);
  }
  $cat=Category::firstOrCreate(['name'=>'Umum'],['description'=>'Kategori contoh','is_active'=>true]);
  foreach([['CS-001','Produk Contoh A',5],['CS-002','Produk Contoh B',3]] as [$sku,$name,$min]){
   $p=Product::firstOrCreate(['sku'=>$sku],['category_id'=>$cat->id,'name'=>$name,'unit'=>'pcs','minimum_stock'=>$min,'is_active'=>true]);
   $i=Inventory::firstOrCreate(['branch_id'=>$b->id,'product_id'=>$p->id],['quantity'=>20]);
   if(!StockMovement::where('branch_id',$b->id)->where('product_id',$p->id)->exists())StockMovement::create(['branch_id'=>$b->id,'product_id'=>$p->id,'user_id'=>User::where('email','owner@cloudstock.test')->value('id'),'type'=>'opening','quantity'=>20,'reference'=>'SEED-OPENING','notes'=>'Stok awal demo','occurred_at'=>now()]);
  }
 }
}
