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
        Schema::create('floor_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')
                ->constrained('buildings')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('floor_number');
            $table->string('name', 100)->nullable();
            $table->string('image_path', 255);
            $table->timestamps();

            $table->unique(['building_id', 'floor_number']);
        });

        if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::getConnection()->statement(
                'ALTER TABLE `floor_plans` ADD CONSTRAINT `chk_floor_plans_floor_number` CHECK (`floor_number` >= 1)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('floor_plans');
    }
};
