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
        Schema::table('projects', function (Blueprint $table) {
            $table->text('highlights_nl')->nullable()->after('description_en');
            $table->text('highlights_en')->nullable()->after('highlights_nl');
            $table->unsignedSmallInteger('year')->nullable()->after('highlights_en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['highlights_nl', 'highlights_en', 'year']);
        });
    }
};
