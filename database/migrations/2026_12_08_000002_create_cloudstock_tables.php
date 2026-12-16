<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('branches',function(Blueprint $t){$t->id();$t->string('code',30)->unique();$t->string('name');$t->text('address')->nullable();$t->string('phone',40)->nullable();$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->text('description')->nullable();$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::create('products',function(Blueprint $t){$t->id();$t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();$t->string('sku',80)->unique();$t->string('name');$t->text('description')->nullable();$t->string('unit',30)->default('pcs');$t->decimal('minimum_stock',14,2)->default(0);$t->boolean('is_active')->default(true);$t->timestamps();$t->index(['name','is_active']);});
  Schema::create('inventories',function(Blueprint $t){$t->id();$t->foreignId('branch_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->decimal('quantity',14,2)->default(0);$t->timestamps();$t->unique(['branch_id','product_id']);});
  Schema::create('stock_movements',function(Blueprint $t){$t->id();$t->foreignId('branch_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('type',30);$t->decimal('quantity',14,2);$t->string('reference')->nullable();$t->text('notes')->nullable();$t->timestampTz('occurred_at')->useCurrent();$t->timestamps();$t->index(['branch_id','product_id','occurred_at']);});
  Schema::create('stock_transfers',function(Blueprint $t){$t->id();$t->string('transfer_number',50)->unique();$t->foreignId('from_branch_id')->constrained('branches')->restrictOnDelete();$t->foreignId('to_branch_id')->constrained('branches')->restrictOnDelete();$t->string('status',20)->default('pending');$t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();$t->foreignId('shipped_by')->nullable()->constrained('users')->nullOnDelete();$t->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();$t->timestampTz('shipped_at')->nullable();$t->timestampTz('received_at')->nullable();$t->text('notes')->nullable();$t->timestamps();});
  Schema::create('stock_transfer_items',function(Blueprint $t){$t->id();$t->foreignId('stock_transfer_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->decimal('quantity',14,2);$t->decimal('received_quantity',14,2)->nullable();$t->timestamps();$t->unique(['stock_transfer_id','product_id']);});
 }
 public function down():void {foreach(['stock_transfer_items','stock_transfers','stock_movements','inventories','products','categories','branches'] as $table) Schema::dropIfExists($table);}
};
