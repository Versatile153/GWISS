<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_card_views', function (Blueprint $table) {
            $table->id();

            // Result card that was used to view the result
            $table->foreignId('result_card_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('ip', 45)->nullable();

            $table->string('user_agent', 255)->nullable();

            $table->timestamp('viewed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_card_views');
    }
};