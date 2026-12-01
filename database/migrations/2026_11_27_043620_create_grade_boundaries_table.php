<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('grade_boundaries', function (Blueprint $table) {
        $table->id();
        $table->string('grade'); // A, B, C, D, E, F
        $table->integer('min_score');
        $table->integer('max_score');
        $table->string('remark'); // Excellent, Very Good, etc.
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_boundaries');
    }
};
