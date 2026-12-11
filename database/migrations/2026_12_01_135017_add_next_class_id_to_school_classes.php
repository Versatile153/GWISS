<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  // php artisan make:migration add_next_class_id_to_school_classes
public function up()
{
    Schema::table('school_classes', function (Blueprint $table) {
        $table->foreignId('next_class_id')->nullable()->after('level')
              ->constrained('school_classes')->nullOnDelete();
    });
}
public function down()
{
    Schema::table('school_classes', function (Blueprint $table) {
        $table->dropConstrainedForeignId('next_class_id');
    });
}
};
