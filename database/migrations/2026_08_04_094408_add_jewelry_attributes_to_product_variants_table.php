<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            // Jewelry-specific variant attributes
            $table->string('metal')->nullable()->after('color_hex');       // e.g. Gold, Silver, Platinum, Rose Gold
            $table->string('purity')->nullable()->after('metal');          // e.g. 14K, 18K, 22K, 925 Silver
            $table->string('gemstone')->nullable()->after('purity');       // e.g. Ruby, Emerald, Diamond, None
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['metal', 'purity', 'gemstone']);
        });
    }
};
