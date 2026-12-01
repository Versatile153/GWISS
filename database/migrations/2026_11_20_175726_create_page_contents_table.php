<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page')->index();      // "home", "about", "contact"
            $table->string('key')->index();       // "hero_title", "hero_lead"
            $table->text('value')->nullable();    // the actual text content
            $table->string('label')->nullable();  // human-readable label for the admin
            $table->timestamps();

            $table->unique(['page', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_contents');
    }
};