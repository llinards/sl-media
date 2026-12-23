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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('service')->nullable()->after('color')->index();
            $table->timestamp('published_at')->nullable()->after('is_published');
            $table->string('desktop_image')->nullable()->change();
        });

        DB::table('projects')->whereIn('slug', ['skin-profile', 'hike-your-mind'])->update(['service' => 'shopify']);
        DB::table('projects')->whereIn('slug', ['vingrosanas-studija', 'siguldas-skati'])->update(['service' => 'booking']);
        DB::table('projects')->where('is_published', true)->update(['published_at' => DB::raw('created_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['service']);
            $table->dropColumn(['service', 'published_at']);
        });
    }
};
