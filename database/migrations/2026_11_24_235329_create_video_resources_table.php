<?php
// database/migrations/2026_01_01_000000_create_video_resources_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('video_resources', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // uploader
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            // Content
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category', 80)->default('General'); // e.g. "WAEC Prep", "Science", "Chapel"
            $table->string('level', 40)->nullable();             // JSS / SSS / All
            $table->string('subject', 80)->nullable();           // Mathematics, Biology...
            $table->string('duration', 20)->nullable();          // human "12:45"

            // Source
            // type: youtube | file | webcam
            $table->enum('source_type', ['youtube', 'file', 'webcam'])->default('youtube');
            $table->string('youtube_id', 30)->nullable();        // e.g. "T8elFJbDS3o"
            $table->string('file_path')->nullable();             // storage path (file/webcam)
            $table->string('thumbnail_path')->nullable();
            $table->string('original_url')->nullable();          // raw youtube URL for reference

            // Workflow
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false);

            // Engagement
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('likes')->default(0);

            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_resources');
    }
};