<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('customers')
            ->where(function ($q) {
                $q->where('can_resell', true)
                    ->orWhere('registration_type', 'admin_reseller');
            })
            ->update(['weekly_quota' => 10]);
    }

    public function down(): void
    {
        DB::table('customers')
            ->where(function ($q) {
                $q->where('can_resell', true)
                    ->orWhere('registration_type', 'admin_reseller');
            })
            ->update(['weekly_quota' => 15]);
    }
};
