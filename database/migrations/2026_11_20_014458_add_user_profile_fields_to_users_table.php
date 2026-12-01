<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->after('id')
                ->constrained('roles')
                ->nullOnDelete();

            $table->string('phone', 30)
                ->nullable()
                ->after('email');

            $table->string('status', 20)
                ->default('active')
                ->index()
                ->after('phone');

            $table->string('avatar')
                ->nullable()
                ->after('status');

            $table->timestamp('last_login_at')
                ->nullable()
                ->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);

            $table->dropColumn([
                'role_id',
                'phone',
                'status',
                'avatar',
                'last_login_at',
            ]);
        });
    }
};