<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('name_transliteration');
            $table->integer('total_verses');
            $table->enum('revelation_place', ['Mecca', 'Medina']);
            $table->json('verses_json')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('surahs');
    }
};