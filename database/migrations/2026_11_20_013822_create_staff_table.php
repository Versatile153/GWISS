<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('staff_number')->unique();               // e.g. GWISS/STF/0034
            $t->string('first_name');
            $t->string('last_name');
            $t->string('other_name')->nullable();
            $t->date('date_of_birth')->nullable();
            $t->enum('gender', ['male', 'female', 'other'])->nullable();
            $t->string('position');                             // Teacher, Principal, Bursar, etc.
            $t->string('department')->nullable();               // Sciences, Arts, Admin, etc.
            $t->string('qualification')->nullable();            // B.Ed, M.Sc, etc.
            $t->date('hired_at')->nullable();
            $t->string('photo')->nullable();
            $t->string('address')->nullable();
            $t->string('emergency_contact_name')->nullable();
            $t->string('emergency_contact_phone')->nullable();
            $t->text('bio')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};