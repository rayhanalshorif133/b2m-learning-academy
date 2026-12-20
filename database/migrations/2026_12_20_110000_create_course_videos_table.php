<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('youtube_id', 20);
            $table->string('title');
            $table->string('episode_bn')->nullable(); // e.g. "লেসন ১ · সম্ভাষণ"
            $table->string('episode_en')->nullable(); // e.g. "Lesson 1 · Greetings"
            $table->string('duration', 10)->nullable(); // e.g. "2:14"
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('youtube_playlist_id', 64)->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn('youtube_playlist_id'));
        Schema::dropIfExists('course_videos');
    }
};
