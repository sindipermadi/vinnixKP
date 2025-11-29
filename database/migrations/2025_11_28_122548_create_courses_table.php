<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            // mentor yang mengajar course ini (user dengan role = mentor)
            $table->unsignedBigInteger('mentor_id')->nullable();

            // boleh dipakai untuk simpan path gambar / thumbnail
            $table->string('thumbnail')->nullable();

            $table->timestamps();

            $table->foreign('mentor_id')
                ->references('id')->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
