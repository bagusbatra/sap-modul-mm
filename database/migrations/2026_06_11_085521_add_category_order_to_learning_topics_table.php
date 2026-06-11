<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('learning_topics', function (Blueprint $table) {
            $table->tinyInteger('category_order')->default(0)->after('order');
        });

        DB::table('learning_topics')->where('category', 'SAP MM Fundamental')->update(['category_order' => 1]);
        DB::table('learning_topics')->where('category', 'Master Data')->update(['category_order' => 2]);
        DB::table('learning_topics')->where('category', 'Procurement Process')->update(['category_order' => 3]);
        DB::table('learning_topics')->where('category', 'Inventory Management')->update(['category_order' => 4]);
        DB::table('learning_topics')->where('category', 'Invoice Verification')->update(['category_order' => 5]);
        DB::table('learning_topics')->where('category', 'Reporting')->update(['category_order' => 6]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('learning_topics', function (Blueprint $table) {
            $table->dropColumn('category_order');
        });
    }
};
