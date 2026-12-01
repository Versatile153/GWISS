<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        if (! Schema::hasColumn('users', 'password_plain')) {
            $table->string('password_plain')->nullable()->after('password');
            // ⚠️ Only if you want to show password again — see notes at bottom
        }
        if (! Schema::hasColumn('users', 'credentials_sent_at')) {
            $table->timestamp('credentials_sent_at')->nullable()->after('last_login_at');
        }
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['password_plain', 'credentials_sent_at']);
    });
}

};
