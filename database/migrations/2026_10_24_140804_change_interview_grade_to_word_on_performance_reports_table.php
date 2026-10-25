<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Letter grades used before the switch to words.
     *
     * @var array<string, string>
     */
    private const LETTER_TO_WORD = [
        'A+' => 'perfect',
        'A' => 'excellent',
        'B' => 'very_good',
        'C' => 'good',
        'D' => 'pass',
        'F' => 'failed',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('performance_reports', function (Blueprint $table) {
            $table->string('interview_grade', 20)->nullable()->change();
        });

        foreach (self::LETTER_TO_WORD as $letter => $word) {
            DB::table('performance_reports')->where('interview_grade', $letter)->update(['interview_grade' => $word]);
        }

        DB::table('performance_reports')
            ->whereNotIn('interview_grade', array_values(self::LETTER_TO_WORD))
            ->update(['interview_grade' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::LETTER_TO_WORD as $letter => $word) {
            DB::table('performance_reports')->where('interview_grade', $word)->update(['interview_grade' => $letter]);
        }

        Schema::table('performance_reports', function (Blueprint $table) {
            $table->string('interview_grade', 4)->nullable()->change();
        });
    }
};
