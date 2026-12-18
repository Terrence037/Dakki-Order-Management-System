<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'brand_type')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('brand_type', 20)->default('house')->index()->after('category');
            });
        }

        // Tag licensed outside brands (Hello Kitty, SpongeBob)
        DB::table('products')
            ->whereIn('category', ['Hello Kitty', 'SpongeBob'])
            ->update(['brand_type' => 'outside']);

        if (!Schema::hasColumn('purchase_order_items', 'brand_type_snapshot')) {
            Schema::table('purchase_order_items', function (Blueprint $table) {
                $table->string('brand_type_snapshot', 20)->default('house')->index()->after('size_snapshot');
            });
        }

        // Backfill existing order line items from products or item names
        $outsideIds = DB::table('products')->where('brand_type', 'outside')->pluck('id')->all();
        if (!empty($outsideIds)) {
            DB::table('purchase_order_items')->whereIn('product_id', $outsideIds)->update(['brand_type_snapshot' => 'outside']);
        }
        foreach (DB::table('purchase_order_items')->whereNull('product_id')->get() as $row) {
            $n = strtolower((string) $row->name_snapshot);
            if (str_contains($n, 'kitty') || str_starts_with($n, 'kt ') || str_contains($n, 'spongebob') || str_starts_with($n, 'sb ') || str_contains($n, 'sanrio')) {
                DB::table('purchase_order_items')->where('id', $row->id)->update(['brand_type_snapshot' => 'outside']);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'brand_type')) {
            Schema::table('products', fn (Blueprint $t) => $t->dropColumn('brand_type'));
        }
        if (Schema::hasColumn('purchase_order_items', 'brand_type_snapshot')) {
            Schema::table('purchase_order_items', fn (Blueprint $t) => $t->dropColumn('brand_type_snapshot'));
        }
    }
};