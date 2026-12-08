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
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(20) NOT NULL DEFAULT 'customer'");
        }

        DB::table('users')->where('role', 'kasir')->update(['role' => 'admin']);

        if (! $this->columnExists('users', 'customer_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('customer_id')
                    ->nullable()
                    ->after('pangkalan_name')
                    ->constrained('customers')
                    ->nullOnDelete();
            });
        }

        $hasRegistrationType = $this->columnExists('customers', 'registration_type');
        $hasCanResell = $this->columnExists('customers', 'can_resell');

        if (! $hasRegistrationType || ! $hasCanResell) {
            Schema::table('customers', function (Blueprint $table) use ($hasRegistrationType, $hasCanResell) {
                if (! $hasRegistrationType) {
                    $table->string('registration_type', 30)->default('mandiri')->after('category');
                }
                if (! $hasCanResell) {
                    $table->boolean('can_resell')->default(false)->after('registration_type');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if ($this->columnExists('users', 'customer_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('customer_id');
            });
        }

        $hasCanResell = $this->columnExists('customers', 'can_resell');
        $hasRegistrationType = $this->columnExists('customers', 'registration_type');

        if ($hasCanResell || $hasRegistrationType) {
            Schema::table('customers', function (Blueprint $table) use ($hasCanResell, $hasRegistrationType) {
                $dropColumns = [];
                if ($hasCanResell) {
                    $dropColumns[] = 'can_resell';
                }
                if ($hasRegistrationType) {
                    $dropColumns[] = 'registration_type';
                }
                $table->dropColumn($dropColumns);
            });
        }
    }
};
