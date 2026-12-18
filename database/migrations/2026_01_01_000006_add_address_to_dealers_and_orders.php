<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('dealers', 'address')) {
            Schema::table('dealers', function (Blueprint $table) {
                $table->string('address')->nullable()->after('name');
            });
        }

        if (!Schema::hasColumn('purchase_orders', 'dealer_address')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->string('dealer_address')->nullable()->after('dealer_name_snapshot');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('dealers', 'address')) {
            Schema::table('dealers', fn (Blueprint $t) => $t->dropColumn('address'));
        }
        if (Schema::hasColumn('purchase_orders', 'dealer_address')) {
            Schema::table('purchase_orders', fn (Blueprint $t) => $t->dropColumn('dealer_address'));
        }
    }
};