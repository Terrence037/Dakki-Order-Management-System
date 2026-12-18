<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->string('category')->index();
            $table->string('size')->nullable();
            $table->integer('moq')->default(1);
            $table->decimal('srp', 10, 2)->default(0);
            $table->decimal('wholesale_price', 10, 2)->default(0);
            $table->decimal('default_discount', 5, 2)->default(5.00);
            $table->decimal('sf_mindanao_spx', 10, 2)->default(0);
            $table->decimal('sf_mindanao_jnt', 10, 2)->default(0);
            $table->decimal('sf_visayas_spx', 10, 2)->default(0);
            $table->decimal('sf_visayas_jnt', 10, 2)->default(0);
            $table->decimal('sf_flash', 10, 2)->default(0);
            $table->longText('image_data')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};