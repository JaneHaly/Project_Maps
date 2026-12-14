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
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_id')
                ->constrained('campuses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('name', 100);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('description', 500)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('summary', 255)->nullable();
            $table->string('badge_label', 50)->nullable();
            $table->string('badge_variant', 20)->nullable();
            $table->string('marker_icon', 50)->nullable();
            $table->string('marker_tone', 20)->nullable();
            $table->boolean('show_in_sidebar')->default(true);
            $table->timestamps();

            $table->index('photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
