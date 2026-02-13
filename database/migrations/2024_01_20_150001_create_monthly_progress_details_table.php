<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('monthly_progress_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monthly_progress_id')->constrained('monthly_progress')->onDelete('cascade');
            $table->foreignId('surah_id')->constrained()->onDelete('cascade');
            $table->integer('from_verse');
            $table->integer('to_verse');
            $table->integer('memorization_quality')->comment('1-10 scale');
            $table->integer('recitation_quality')->comment('1-10 scale');
            $table->integer('tajweed_quality')->comment('1-10 scale');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('monthly_progress_details');
    }
};