<?php

use App\Models\BreadcrumbBanner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('breadcrumb_banners')) {
            return;
        }

        $eventsPage = collect(BreadcrumbBanner::supportedPages())->firstWhere('slug', 'events');
        if ($eventsPage) {
            BreadcrumbBanner::firstOrCreate(
                ['page_slug' => $eventsPage['slug']],
                [
                    'page_name' => $eventsPage['name'],
                    'breadcrumb_title' => $eventsPage['breadcrumb_title'],
                    'title' => $eventsPage['title'],
                    'highlighted_title' => $eventsPage['highlighted_title'],
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('breadcrumb_banners')) {
            BreadcrumbBanner::where('page_slug', 'events')->delete();
        }
    }
};
