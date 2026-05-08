<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tag_video', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->cascadeOnDelete();
            $table->foreignId('video_tag_id')->constrained('video_tags')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['video_id', 'video_tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tag_video');
    }
};
