<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function columnExists(string $table, string $column): bool
    {
        if (DB::getDriverName() === 'mysql') {
            $result = DB::selectOne(
                'SELECT COUNT(*) AS cnt FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?',
                [$table, $column]
            );

            return ((int) ($result->cnt ?? 0)) > 0;
        }

        return Schema::hasColumn($table, $column);
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hasProductId = $this->columnExists('transactions', 'product_id');
        $hasBookingId = $this->columnExists('transactions', 'booking_id');

        if (! $hasProductId || ! $hasBookingId) {
            Schema::table('transactions', function (Blueprint $table) use ($hasProductId, $hasBookingId) {
                if (! $hasProductId) {
                    $table->foreignId('product_id')
                        ->nullable()
                        ->after('user_id')
                        ->constrained('products')
                        ->nullOnDelete();
                }

                if (! $hasBookingId) {
                    $table->foreignId('booking_id')
                        ->nullable()
                        ->after('product_id')
                        ->constrained('product_bookings')
                        ->nullOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasBookingId = $this->columnExists('transactions', 'booking_id');
        $hasProductId = $this->columnExists('transactions', 'product_id');

        if ($hasBookingId || $hasProductId) {
            Schema::table('transactions', function (Blueprint $table) use ($hasBookingId, $hasProductId) {
                if ($hasBookingId) {
                    $table->dropConstrainedForeignId('booking_id');
                }
                if ($hasProductId) {
                    $table->dropConstrainedForeignId('product_id');
                }
            });
        }
    }
};
