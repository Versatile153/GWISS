<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // php artisan make:migration create_student_promotions_table
public function up()
{
    Schema::create('student_promotions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('from_class_id')->constrained('school_classes');
        $table->foreignId('to_class_id')->nullable()->constrained('school_classes');
        $table->string('session', 20);                 // e.g. 2026/2027
        $table->enum('action', ['promoted', 'repeated', 'graduated']);
        $table->unsignedBigInteger('processed_by')->nullable();
        $table->timestamps();

        // a student can only be processed once per session from a given class
        $table->unique(['user_id', 'from_class_id', 'session']);
    });
}
};
