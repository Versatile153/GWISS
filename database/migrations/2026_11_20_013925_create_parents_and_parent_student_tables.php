<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('parents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('first_name');
            $t->string('last_name');
            $t->string('relationship')->default('parent');      // father, mother, guardian, other
            $t->string('phone');
            $t->string('occupation')->nullable();
            $t->string('address')->nullable();
            $t->string('photo')->nullable();
            $t->timestamps();
        });

        // Parent ↔ Student pivot (a parent may have multiple children)
        Schema::create('parent_student', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->constrained('parents')->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $t->unique(['parent_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_student');
        Schema::dropIfExists('parents');
    }
};