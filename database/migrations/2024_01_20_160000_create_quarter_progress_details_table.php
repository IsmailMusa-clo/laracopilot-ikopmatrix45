<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quarter_progress_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->integer('quarter');
            $table->integer('year');
            $table->integer('total_surahs_memorized')->default(0);
            $table->integer('total_verses_memorized')->default(0);
            $table->decimal('average_grade', 5, 2)->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quarter_progress_details');
    }
};