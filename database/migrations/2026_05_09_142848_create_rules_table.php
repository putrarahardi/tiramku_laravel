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
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->float('condition_temperature_min')->nullable();
            $table->float('condition_temperature_max')->nullable();
            $table->float('condition_humidity_min')->nullable();
            $table->float('condition_humidity_max')->nullable();
            $table->string('condition_location')->nullable();
            $table->string('condition_lighting')->nullable();
            $table->text('recommendation_text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
