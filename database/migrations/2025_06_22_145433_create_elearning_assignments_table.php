<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElearningAssignmentsTable extends Migration
{
    public function up()
    {
        Schema::create('elearning_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('external_link')->nullable();
            $table->text('description')->nullable();
            $table->date('due_date')->nullable();
            $table->string('teacher_name');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('elearning_assignments');
    }
}