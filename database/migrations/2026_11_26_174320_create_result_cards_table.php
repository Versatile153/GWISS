<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_cards', function (Blueprint $table) {
            $table->id();

            // Human-readable card serial
            // Example: GWISS-2026-000123
            $table->string('serial', 32)->unique();

            // Hashed PIN — never store plaintext PIN
            $table->string('pin_hash');

            // Result sheet this card provides access to
            $table->foreignId('result_sheet_id')
                ->constrained()
                ->cascadeOnDelete();

            // Student who owns the result card
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Maximum number of times the card can be used
            $table->unsignedTinyInteger('max_uses')->default(5);

            // Number of times the card has been used
            $table->unsignedTinyInteger('used_count')->default(0);

            // Optional hard expiry
            $table->timestamp('expires_at')->nullable();

            // First and most recent usage
            $table->timestamp('first_used_at')->nullable();
            $table->timestamp('last_used_at')->nullable();

            // Admin/staff who generated the card
            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(
                ['student_id', 'result_sheet_id'],
                'result_cards_student_sheet_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_cards');
    }
};