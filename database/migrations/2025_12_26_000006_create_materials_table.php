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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('course_modules')->onDelete('cascade');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->enum('type', ['video', 'document', 'link'])->default('video');
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_size')->nullable();
            $table->string('video_url')->nullable()->comment('External video URL (YouTube, Vimeo)');
            $table->string('video_duration')->nullable()->comment('Duration in format HH:MM:SS');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_preview')->default(false)->comment('Can be viewed without purchase');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['module_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
