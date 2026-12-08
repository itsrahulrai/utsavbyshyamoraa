<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ADDITIVE ONLY: adds one nullable column to `orders`.
 * Used to guarantee the Meta "Purchase" event is sent at most once per order.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'purchase_tracked_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('purchase_tracked_at')->nullable()->after('delivered_at');
            });
        }

        // Every order that already exists was placed before tracking went live:
        // mark them as "already tracked" so they can never fire a Purchase later.
        DB::table('orders')
            ->whereNull('purchase_tracked_at')
            ->update(['purchase_tracked_at' => DB::raw('COALESCE(created_at, NOW())')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'purchase_tracked_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('purchase_tracked_at');
            });
        }
    }
};
