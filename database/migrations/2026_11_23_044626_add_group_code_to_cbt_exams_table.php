<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cbt_exams', function (Blueprint $table) {
            $table->string('group_code', 40)->nullable()->after('staff_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('cbt_exams', function (Blueprint $table) {
            $table->dropIndex(['group_code']);
            $table->dropColumn('group_code');
        });
    }
};