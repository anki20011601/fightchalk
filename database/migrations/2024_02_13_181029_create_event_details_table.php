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
        Schema::create('event_details', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id');
            $table->string('event_type');
            $table->string('event_weight');
            $table->string('playerone_name');
            $table->string('playerone_flag');
            $table->string('playerone_odds');
            $table->string('playerone_points');

            $table->string('playertwo_name');
            $table->string('playertwo_flag');
            $table->string('playertwo_odds');
            $table->string('playertwo_points');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_details');
    }
};
