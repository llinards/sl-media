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
        Schema::table('contact_us_messages', function (Blueprint $table) {
            $table->string('website')->nullable()->after('id');
            $table->string('customer_name')->nullable()->change();
            $table->string('company_name')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->text('question')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * The other columns stay nullable, because rows without those values cannot go back.
     */
    public function down(): void
    {
        Schema::table('contact_us_messages', function (Blueprint $table) {
            $table->dropColumn('website');
        });
    }
};
