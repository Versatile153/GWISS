<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('admission_number')->unique();           // e.g. GWISS/2026/0123
            $t->string('first_name');
            $t->string('last_name');
            $t->string('other_name')->nullable();
            $t->date('date_of_birth');
            $t->enum('gender', ['male', 'female', 'other']);
            $t->string('class_level');                         // JSS1, JSS2, JSS3, SSS1, SSS2, SSS3
            $t->string('stream')->nullable();                   // science, arts, commercial (SSS only)
            $t->string('house')->nullable();                    // boarding house
            $t->string('boarding_status')->default('day');      // day, weekly, full
            $t->string('previous_school')->nullable();
            $t->string('photo')->nullable();
            $t->string('guardian_name');
            $t->string('guardian_phone');
            $t->string('guardian_email')->nullable();
            $t->string('address')->nullable();
            $t->string('blood_group')->nullable();
            $t->string('genotype')->nullable();
            $t->text('medical_notes')->nullable();
            $t->date('enrolled_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};