<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('dealers', 'city')) {
            Schema::table('dealers', function (Blueprint $table) {
                $table->string('city')->nullable()->after('name');
            });
        }

        if (!Schema::hasColumn('purchase_orders', 'city')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->string('city')->nullable()->after('dealer_name_snapshot');
                $table->string('po_control_no')->nullable()->index()->after('po_number');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('dealers', 'city')) {
            Schema::table('dealers', fn (Blueprint $t) => $t->dropColumn('city'));
        }
        if (Schema::hasColumn('purchase_orders', 'po_control_no')) {
            Schema::table('purchase_orders', fn (Blueprint $t) => $t->dropColumn(['city', 'po_control_no']));
        }
    }
};