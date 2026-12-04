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
        Schema::create('event_sub_tabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_tab_id')->constrained('event_tabs')->onDelete('cascade');
            $table->string('name');
            $table->json('images')->nullable();
            $table->json('videos')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_sub_tabs');
    }
};
