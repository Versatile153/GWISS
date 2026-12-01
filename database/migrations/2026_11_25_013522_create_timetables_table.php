<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_class_id')
                ->constrained('school_classes')
                ->cascadeOnDelete();

            $table->foreignId('subject_id')
                ->nullable()
                ->constrained('subjects')
                ->nullOnDelete();

            $table->foreignId('staff_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('session', 20);
            $table->string('term', 20);

            $table->enum('day', [
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'Saturday',
            ]);

            $table->time('start_time');
            $table->time('end_time');

            $table->string('room', 50)->nullable();

            $table->timestamps();

            $table->index(
                ['school_class_id', 'session', 'term', 'day'],
                'timetables_class_session_term_day_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};