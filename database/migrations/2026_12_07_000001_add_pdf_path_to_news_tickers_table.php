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
        if (!Schema::hasColumn('news_tickers', 'pdf_path')) {
            Schema::table('news_tickers', function (Blueprint $table) {
                $table->string('pdf_path')->nullable()->after('link_url');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('news_tickers', 'pdf_path')) {
            Schema::table('news_tickers', function (Blueprint $table) {
                $table->dropColumn('pdf_path');
            });
        }
    }
};
