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
        Schema::table('performance_reports', function (Blueprint $table) {
            $table->unsignedTinyInteger('interview_score')->nullable()->after('interview_grade');
            $table->string('mid_exam_report_path')->nullable()->after('final_exam');
            $table->string('final_exam_report_path')->nullable()->after('mid_exam_report_path');
            $table->string('interview_report_path')->nullable()->after('interview_poster_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('performance_reports', function (Blueprint $table) {
            $table->dropColumn(['interview_score', 'mid_exam_report_path', 'final_exam_report_path', 'interview_report_path']);
        });
    }
};
