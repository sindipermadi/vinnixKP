<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();

            // Course yang diikuti
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            // Student yang ikut
            $table->foreignIdFor(User::class, 'student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Status pendaftarannya
            $table->string('status')->default('enrolled'); // enrolled | completed | cancelled

            $table->timestamps();

            // Supaya 1 user tidak dobel daftar course yang sama
            $table->unique(['course_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_enrollments');
    }
};
