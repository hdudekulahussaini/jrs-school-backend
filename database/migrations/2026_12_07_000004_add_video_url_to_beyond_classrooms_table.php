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
        if (!Schema::hasColumn('beyond_classrooms', 'video_url')) {
            Schema::table('beyond_classrooms', function (Blueprint $table) {
                $table->string('video_url', 1000)->nullable()->after('image_path');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('beyond_classrooms', 'video_url')) {
            Schema::table('beyond_classrooms', function (Blueprint $table) {
                $table->dropColumn('video_url');
            });
        }
    }
};
