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
    Schema::create('course_modules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        // tipe konten kalau mau kamu kembangkan lagi (video, text, quiz, dll)
        $table->enum('content_type', ['text', 'video'])->default('text');
        $table->string('video_url')->nullable(); // link youtube / video lain
        $table->text('content')->nullable();     // materi tertulis
        $table->unsignedInteger('position')->default(1); // urutan module
        $table->boolean('is_published')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_modules');
    }
};
