<?php

use App\Support\ProjectImage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * New screenshots get their smaller versions when they are uploaded. This makes them for the
     * ones that are already stored, before the pages that need them go live.
     */
    public function up(): void
    {
        DB::table('projects')
            ->whereNotNull('desktop_image')
            ->pluck('desktop_image')
            ->filter(fn (string $path): bool => Storage::disk('public')->exists($path))
            ->each(fn (string $path) => ProjectImage::storePreviews($path));
    }

    /**
     * Reverse the migrations.
     *
     * The smaller versions stay, because they do no harm and are removed together with their screenshot.
     */
    public function down(): void
    {
        //
    }
};
