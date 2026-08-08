<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Migrasi ML: Random Forest (23 fitur lama) -> Logistic Regression (33 fitur,
 * hasil notebook BurnoutShield_ML_Analysis_DONE_.ipynb, BAB 3.4-3.7).
 *
 * Kolom LAMA tidak dihapus (agar data historis tidak rusak), hanya sudah
 * tidak dipakai lagi oleh pipeline prediksi baru. Kolom job_role, company_size,
 * dan work_mode diubah dari enum ke string karena daftar kategori pada dataset
 * baru berbeda dari daftar enum lama (validasi kini dilakukan di level aplikasi
 * terhadap category_classes.json hasil notebook).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── demographic_data: fitur profil (13 dari 33 fitur) ─────────────
        Schema::table('demographic_data', function (Blueprint $table) {
            $table->string('country')->nullable()->after('gender');
            $table->string('seniority_level')->nullable()->after('job_role');
            $table->decimal('years_at_company', 4, 1)->nullable()->after('experience_years');
            $table->string('industry')->nullable()->after('company_size');
            $table->integer('salary_usd')->nullable()->after('work_mode');
            $table->integer('team_size')->nullable()->after('salary_usd');
            $table->boolean('therapy_access')->default(false)->after('team_size');
        });

        // job_role / company_size / work_mode: enum -> string (kategori dataset baru)
        if (Schema::hasColumn('demographic_data', 'job_role')) {
            DB::statement('ALTER TABLE demographic_data MODIFY job_role VARCHAR(255) NULL');
            DB::statement('ALTER TABLE demographic_data MODIFY company_size VARCHAR(255) NULL');
            DB::statement('ALTER TABLE demographic_data MODIFY work_mode VARCHAR(255) NULL');
        }

        // ── assessments: fitur per-assessment (20 dari 33 fitur) ──────────
        Schema::table('assessments', function (Blueprint $table) {
            $table->integer('vacation_days_taken')->nullable()->default(10)->after('meetings_per_day');
            $table->decimal('deadline_pressure_score', 4, 1)->nullable()->default(5)->after('vacation_days_taken');
            $table->decimal('autonomy_score', 4, 1)->nullable()->default(5)->after('deadline_pressure_score');
            $table->decimal('stress_score', 4, 1)->nullable()->default(5)->after('autonomy_score');
            $table->unsignedTinyInteger('phq9_score')->nullable()->default(0)->after('stress_score'); // 0-27
            $table->unsignedTinyInteger('gad7_score')->nullable()->default(0)->after('phq9_score'); // 0-21
            $table->boolean('uses_therapy')->default(false)->after('gad7_score');
            $table->boolean('seeks_mental_health_support')->default(false)->after('uses_therapy');
            $table->boolean('job_change_intention')->default(false)->after('seeks_mental_health_support');
            $table->boolean('ai_tools_daily')->default(false)->after('job_change_intention');
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn([
                'vacation_days_taken', 'deadline_pressure_score', 'autonomy_score',
                'stress_score', 'phq9_score', 'gad7_score', 'uses_therapy',
                'seeks_mental_health_support', 'job_change_intention', 'ai_tools_daily',
            ]);
        });

        Schema::table('demographic_data', function (Blueprint $table) {
            $table->dropColumn([
                'country', 'seniority_level', 'years_at_company', 'industry',
                'salary_usd', 'team_size', 'therapy_access',
            ]);
        });
    }
};
