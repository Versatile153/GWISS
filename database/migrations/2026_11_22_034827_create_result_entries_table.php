<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_sheet_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->json('scores');            // { "kick_off": 5, "weekly": 2, ... }
            $table->decimal('total', 8, 2)->default(0);
            $table->string('grade')->nullable();
            $table->decimal('highest_in_class', 8, 2)->nullable();
            $table->decimal('lowest_in_class', 8, 2)->nullable();
            $table->decimal('average', 8, 2)->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_entries');
    }
};