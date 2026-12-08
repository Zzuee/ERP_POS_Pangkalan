<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->string('type', 30); // subsidi, non_subsidi, air_galon
            $table->string('unit', 20)->default('tabung');
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->boolean('is_subsidized')->default(false);
            $table->unsignedInteger('max_retail_qty')->default(2);
            $table->unsignedInteger('max_reseller_qty')->default(20);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
