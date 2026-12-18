<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->date('order_date')->index();
            $table->foreignId('dealer_id')->nullable()->constrained('dealers')->nullOnDelete();
            $table->string('dealer_name_snapshot');
            $table->enum('region', ['mindanao', 'visayas'])->default('mindanao');
            $table->string('courier')->default('SPX');
            $table->string('remarks')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('cheque_no')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('rebate_deduction', 12, 2)->default(0);
            $table->decimal('served_net', 12, 2)->default(0);
            $table->boolean('is_cancelled')->default(false);
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('code_snapshot')->nullable();
            $table->string('name_snapshot');
            $table->string('size_snapshot')->nullable();
            $table->integer('qty');
            $table->decimal('wholesale_snapshot', 10, 2);
            $table->decimal('discount_snapshot', 5, 2)->default(5.00);
            $table->integer('moq_snapshot')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
    }
};