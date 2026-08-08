<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Notebook baru menghasilkan 4 kelas target (Low, Moderate, High, Severe),
 * berbeda dari model Random Forest lama yang hanya 3 kelas (Low, Moderate, High).
 * Migration ini menambahkan 'Severe' ke enum risk_level dan mengganti default
 * model_used dari 'Random Forest' menjadi 'Logistic Regression'.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE prediction_results MODIFY risk_level ENUM('Low','Moderate','High','Severe') NOT NULL");
        DB::statement("ALTER TABLE prediction_results MODIFY model_used VARCHAR(255) NOT NULL DEFAULT 'Logistic Regression'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE prediction_results MODIFY risk_level ENUM('Low','Moderate','High') NOT NULL");
        DB::statement("ALTER TABLE prediction_results MODIFY model_used VARCHAR(255) NOT NULL DEFAULT 'Random Forest'");
    }
};
