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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('url');
            $table->string('color', 7);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(false);
            $table->json('summary');
            $table->json('industry');
            $table->json('deliverables');
            $table->json('solution');
            $table->json('challenge')->nullable();
            $table->json('outcome')->nullable();
            $table->string('desktop_image');
            $table->string('mobile_image')->nullable();
            $table->string('before_image')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
