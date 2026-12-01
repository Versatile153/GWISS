<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Roles
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();       // student, parent, staff, admin
            $t->string('label');                // Student, Parent / Guardian, etc.
            $t->string('description')->nullable();
            $t->timestamps();
        });

        // Permissions
        Schema::create('permissions', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();       // e.g. view.results, manage.fees
            $t->string('label');
            $t->string('group')->nullable();    // grouping for UI
            $t->timestamps();
        });

        // Role ↔ Permission pivot
        Schema::create('permission_role', function (Blueprint $t) {
            $t->id();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->unique(['role_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};