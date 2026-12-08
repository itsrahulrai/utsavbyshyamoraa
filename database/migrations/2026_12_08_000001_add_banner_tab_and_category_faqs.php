<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'open_new_tab')) {
                $table->boolean('open_new_tab')->default(false)->after('link');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->longText('description')->nullable()->change();
            if (!Schema::hasColumn('categories', 'faqs')) {
                $table->json('faqs')->nullable()->after('meta_keywords');
            }
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            if (Schema::hasColumn('banners', 'open_new_tab')) {
                $table->dropColumn('open_new_tab');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'faqs')) {
                $table->dropColumn('faqs');
            }
        });
    }
};
