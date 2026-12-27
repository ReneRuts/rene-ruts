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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->default('event');
            $table->date('held_on')->nullable()->index();
            $table->string('location')->nullable();
            $table->string('organizer_name')->nullable();
            $table->string('organizer_url')->nullable();
            $table->text('description_nl')->nullable();
            $table->text('description_en')->nullable();
            $table->string('url')->nullable();
            $table->json('people')->nullable();
            $table->json('links')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
