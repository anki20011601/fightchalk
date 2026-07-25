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
        Schema::create('vpm_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->string('title');
            $table->longText('description');
            $table->string('offer');
            $table->string('content1');
            $table->string('content2');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vpm_reviews');
    }
};
