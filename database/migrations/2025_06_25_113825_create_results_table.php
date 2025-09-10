<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');

            $table->float('kick_off_test')->nullable();
            $table->float('weekly_exercise')->nullable();
            $table->float('take_home_assignment')->nullable();
            $table->float('project')->nullable();
            $table->float('mid_term_test')->nullable();
            $table->float('exam')->nullable();

            $table->float('total_score')->nullable();
            $table->string('grade')->nullable();
            $table->unsignedInteger('position')->nullable();
            $table->float('highest_score')->nullable();
            $table->float('lowest_score')->nullable();
            $table->float('average')->nullable();
            $table->string('remark')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('results');
    }
};
