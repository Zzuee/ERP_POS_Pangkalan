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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->integer('filled_stock')->default(0);
            $table->integer('empty_stock')->default(0);
            $table->integer('damaged_stock')->default(0);
            $table->decimal('unit_price', 12, 2)->default(19000);
            $table->decimal('hpp_price', 12, 2)->default(16000);
            $table->integer('do_incoming')->default(0);
            $table->string('do_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
