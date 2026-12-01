<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_columns', function (Blueprint $table) {
            $table->id();
            $table->string('key');             // e.g. 'kick_off'
            $table->string('label');           // e.g. 'KICK-OFF'
            $table->integer('max_score');      // e.g. 5
            $table->integer('weight')->nullable(); // percentage weight (optional)
            $table->boolean('is_calculated')->default(false); // e.g. TOTAL is calculated
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_columns');
    }
};