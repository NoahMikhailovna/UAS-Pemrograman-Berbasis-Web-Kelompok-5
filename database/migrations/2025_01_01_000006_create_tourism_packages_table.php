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
        Schema::create('tourism_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('itinerary')->nullable();
            $table->integer('duration_days');
            $table->decimal('price', 12, 2);
            $table->integer('max_participants')->default(0);
            $table->integer('current_participants')->default(0);
            $table->string('difficulty_level'); // easy, moderate, hard
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('included_items'); // JSON
            $table->text('not_included_items'); // JSON
            $table->string('guide_name')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tourism_packages');
    }
};
