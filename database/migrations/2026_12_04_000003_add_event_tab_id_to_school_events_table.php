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
        Schema::table('school_events', function (Blueprint $table) {
            $table->foreignId('event_tab_id')
                ->nullable()
                ->after('image_path')
                ->constrained('event_tabs')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('school_events', function (Blueprint $table) {
            $table->dropForeign(['event_tab_id']);
            $table->dropColumn('event_tab_id');
        });
    }
};
