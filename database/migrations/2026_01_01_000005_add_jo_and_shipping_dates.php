<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_orders', 'jo_number')) {
                $table->string('jo_number')->nullable()->index()->after('po_control_no');
            }
            if (!Schema::hasColumn('purchase_orders', 'jo_date')) {
                $table->date('jo_date')->nullable()->after('jo_number');
            }
            if (!Schema::hasColumn('purchase_orders', 'date_shipped')) {
                $table->date('date_shipped')->nullable()->after('jo_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $cols = array_filter(['jo_number', 'jo_date', 'date_shipped'], fn($c) => Schema::hasColumn('purchase_orders', $c));
            if ($cols) $table->dropColumn($cols);
        });
    }
};