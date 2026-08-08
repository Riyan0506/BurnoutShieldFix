<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\DemographicData;
use App\Models\ModelPerformance;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin BurnoutShield',
            'email'    => 'admin@burnoutshield.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        DemographicData::create([
            'user_id'          => $admin->id,
            'age'              => 30,
            'gender'           => 'Male',
            'country'          => 'USA',
            'job_role'         => 'Software Engineer',
            'seniority_level'  => 'Senior',
            'experience_years' => 5,
            'years_at_company' => 2.5,
            'company_size'     => 'Mid (201-1000)',
            'industry'         => 'SaaS / Cloud',
            'work_mode'        => 'Hybrid',
            'salary_usd'       => 95000,
            'team_size'        => 8,
            'therapy_access'   => true,
        ]);

        // Demo employee
        $employee = User::create([
            'name'     => 'Demo Employee',
            'email'    => 'employee@burnoutshield.id',
            'password' => Hash::make('password'),
            'role'     => 'employee',
        ]);

        DemographicData::create([
            'user_id'          => $employee->id,
            'age'              => 28,
            'gender'           => 'Female',
            'country'          => 'India',
            'job_role'         => 'Frontend Developer',
            'seniority_level'  => 'Mid',
            'experience_years' => 3,
            'years_at_company' => 1.2,
            'company_size'     => 'Startup (1-50)',
            'industry'         => 'AI / ML Startup',
            'work_mode'        => 'Remote',
            'salary_usd'       => 55000,
            'team_size'        => 5,
            'therapy_access'   => false,
        ]);

        // Seed model performance from metrics.json (Logistic Regression pipeline).
        // New format stores a single 'test_metrics' block instead of the old
        // multi-algorithm 'models' comparison used by the Random Forest run.
        $metricsPath = base_path('../ml-engine/models/metrics.json');
        if (file_exists($metricsPath)) {
            $metrics = json_decode(file_get_contents($metricsPath), true);
            $test    = $metrics['test_metrics'] ?? [];

            if (! empty($test)) {
                ModelPerformance::create([
                    'model_name'       => $metrics['model'] ?? 'Logistic Regression',
                    'accuracy'         => $test['Accuracy'] ?? 0,
                    'precision_score'  => $test['Precision (Macro)'] ?? 0,
                    'recall_score'     => $test['Recall (Macro)'] ?? 0,
                    'f1_score'         => $test['F1-Score (Macro)'] ?? 0,
                    'roc_auc'          => $test['ROC-AUC (OvR)'] ?? 0,
                    'balancing_method' => 'None (no SMOTE / oversampling)',
                    'is_best'          => true,
                ]);
            }
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   Admin:    admin@burnoutshield.id / password');
        $this->command->info('   Employee: employee@burnoutshield.id / password');
    }
}
