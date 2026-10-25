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
        Schema::create('performance_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('attendance')->nullable();
            $table->unsignedTinyInteger('lab_assignments')->nullable();
            $table->unsignedTinyInteger('case_study_assignments')->nullable();
            $table->unsignedTinyInteger('mid_exam')->nullable();
            $table->unsignedTinyInteger('final_exam')->nullable();
            $table->string('interview_grade', 4)->nullable();
            $table->text('interview_note')->nullable();
            $table->string('interviewer_name')->nullable();
            $table->string('interviewer_title')->nullable();
            $table->string('interview_video_url')->nullable();
            $table->string('interview_poster_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_reports');
    }
};
