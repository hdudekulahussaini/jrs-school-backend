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
        if (!Schema::hasColumn('principal_messages', 'qualifications')) {
            Schema::table('principal_messages', function (Blueprint $table) {
                $table->string('qualifications', 500)->nullable()->after('sub_title');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('principal_messages', 'qualifications')) {
            Schema::table('principal_messages', function (Blueprint $table) {
                $table->dropColumn('qualifications');
            });
        }
    }
};
