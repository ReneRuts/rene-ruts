<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('image_path')->nullable()->after('repository_url');
            $table->string('theme')->default('ocean')->after('image_path');
        });

        // Give projects that already exist a slug.
        DB::table('projects')->whereNull('slug')->orderBy('id')->get()->each(function (object $project): void {
            $base = Str::slug(str_replace('.', '-', $project->title)) ?: 'project';
            $slug = DB::table('projects')->where('slug', $base)->exists() ? $base.'-'.$project->id : $base;

            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'image_path', 'theme']);
        });
    }
};
