<?php

namespace App\Support;

/**
 * Single source of truth for the 33 ML features used by the Logistic
 * Regression pipeline (mirrors BurnoutShield_ML_Analysis_DONE_.ipynb,
 * BAB 3.4-3.7). Feature order below is the exact order the model expects
 * (SELECTED_FEATURES, k = 33, ranked by validated Mutual Information score).
 */
class BurnoutFeatures
{
    /** Exact order the model expects — DO NOT reorder without retraining. */
    public const SELECTED_FEATURES = [
        'stress_score', 'gad7_score', 'phq9_score', 'phq9_category', 'gad7_category',
        'work_hours_per_week', 'meetings_per_day', 'seniority_level', 'sleep_hours_per_night',
        'job_change_intention', 'vacation_days_taken', 'seeks_mental_health_support',
        'exercise_days_per_week', 'social_support_score', 'salary_usd', 'manager_support_score',
        'deadline_pressure_score', 'ai_tools_daily', 'gender', 'autonomy_score', 'work_mode',
        'therapy_access', 'uses_therapy', 'job_satisfaction_score', 'country', 'industry',
        'company_size', 'team_size', 'age', 'years_at_company', 'job_role', 'years_experience',
        'work_life_balance_score',
    ];

    public const CLASS_ORDER = ['Low', 'Moderate', 'High', 'Severe'];

    public const CATEGORICAL_FEATURES = [
        'gender', 'country', 'job_role', 'seniority_level', 'company_size',
        'industry', 'work_mode', 'phq9_category', 'gad7_category',
    ];

    // Category options exactly as produced by the notebook's LabelEncoder
    // (see burnoutshield_models/category_classes.json).
    public const GENDER_OPTIONS = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];

    public const COUNTRY_OPTIONS = [
        'Australia', 'Brazil', 'Canada', 'France', 'Germany', 'India',
        'Indonesia', 'Netherlands', 'Singapore', 'UK', 'USA',
    ];

    public const JOB_ROLE_OPTIONS = [
        'Backend Developer', 'Cloud Engineer', 'Cybersecurity Engineer', 'Data Analyst',
        'Data Scientist', 'DevOps Engineer', 'Frontend Developer', 'Full Stack Developer',
        'ML Engineer', 'Product Manager', 'QA Engineer', 'Software Engineer',
        'Other',
    ];

    public const SENIORITY_OPTIONS = ['Junior', 'Lead', 'Manager', 'Mid', 'Principal', 'Senior'];

    public const COMPANY_SIZE_OPTIONS = [
        'Startup (1-50)', 'Small (51-200)', 'Mid (201-1000)', 'Large (1001-5000)', 'Enterprise (5000+)',
    ];

    public const INDUSTRY_OPTIONS = [
        'AI / ML Startup', 'Consulting', 'Cybersecurity', 'E-commerce', 'Enterprise Software',
        'Fintech', 'Gaming', 'Healthcare Tech', 'SaaS / Cloud', 'Social Media / AdTech',
        'Other',
    ];

    public const WORK_MODE_OPTIONS = ['Hybrid', 'On-site', 'Remote'];

    /**
     * Derive PHQ-9 category label from raw score (0-27), matching the
     * dataset's clinical banding exactly.
     */
    public static function phq9Category(int $score): string
    {
        return match (true) {
            $score <= 4  => 'None (0-4)',
            $score <= 9  => 'Mild (5-9)',
            $score <= 14 => 'Moderate (10-14)',
            $score <= 19 => 'Moderately Severe (15-19)',
            default      => 'Severe (20-27)',
        };
    }

    /**
     * Derive GAD-7 category label from raw score (0-21), matching the
     * dataset's clinical banding exactly.
     */
    public static function gad7Category(int $score): string
    {
        return match (true) {
            $score <= 4  => 'Minimal (0-4)',
            $score <= 9  => 'Mild (5-9)',
            $score <= 14 => 'Moderate (10-14)',
            default      => 'Severe (15-21)',
        };
    }

    // Per project spec: Low=#22C55E, Moderate=#FACC15, High=#EF4444, Severe=#991B1B
    public static function riskColorKey(string $riskLevel): string
    {
        return match ($riskLevel) {
            'Severe'   => 'red',
            'High'     => 'red',
            'Moderate' => 'warning',
            'Low'      => 'success',
            default    => 'gray',
        };
    }

    public static function riskColorHex(string $riskLevel): string
    {
        return match ($riskLevel) {
            'Severe'   => '#991B1B',
            'High'     => '#EF4444',
            'Moderate' => '#FACC15',
            'Low'      => '#22C55E',
            default    => '#6B7280',
        };
    }

    /**
     * Translate risk level to current locale
     */
    public static function translateRiskLevel(string $riskLevel): string
    {
        return match ($riskLevel) {
            'Severe'   => __('Severe'),
            'High'     => __('High'),
            'Moderate' => __('Moderate'),
            'Low'      => __('Low'),
            default    => $riskLevel,
        };
    }

    /**
     * Get localized option for dropdowns based on locale
     */
    public static function getLocalizedGenderOptions(): array
    {
        return [
            'Female' => __('Female'),
            'Male' => __('Male'),
            'Non-binary' => __('Non-binary'),
            'Prefer not to say' => __('Prefer not to say'),
        ];
    }

    public static function getLocalizedSeniorityOptions(): array
    {
        return [
            'Junior' => __('Junior'),
            'Mid' => __('Mid'),
            'Senior' => __('Senior'),
            'Lead' => __('Lead'),
            'Manager' => __('Manager'),
            'Principal' => __('Principal'),
        ];
    }

    public static function getLocalizedWorkModeOptions(): array
    {
        return [
            'Hybrid' => __('Hybrid'),
            'On-site' => __('On-site'),
            'Remote' => __('Remote'),
        ];
    }

    public static function getLocalizedCompanySizeOptions(): array
    {
        return [
            'Startup (1-50)' => __('Startup (1-50)'),
            'Small (51-200)' => __('Small (51-200)'),
            'Mid (201-1000)' => __('Mid (201-1000)'),
            'Large (1001-5000)' => __('Large (1001-5000)'),
            'Enterprise (5000+)' => __('Enterprise (5000+)'),
        ];
    }
}
