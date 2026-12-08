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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique()->index();
            $table->string('no_kk', 16)->nullable();
            $table->string('name');
            $table->text('address')->nullable();
            $table->enum('category', ['rumah_tangga', 'usaha_mikro'])->default('rumah_tangga');
            $table->unsignedInteger('weekly_quota')->default(2);
            $table->enum('verification_status', ['terverifikasi', 'pending', 'diblokir'])->default('terverifikasi');
            $table->string('phone', 25)->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
