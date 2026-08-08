<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Support\BurnoutFeatures;

class Assessment extends Model
{
    protected $fillable = [
        'user_id',
        // Legacy columns (kept for historical data, no longer sent to the ML model)
        'overtime_hours', 'deadlines_missed', 'screen_time_hours', 'caffeine_intake',
        'has_therapy', 'seeks_professional_help', 'stress_level', 'anxiety_score', 'depression_score',
        // Active columns, reused for the new 33-feature pipeline
        'work_hours_per_week', 'meetings_per_day', 'job_satisfaction', 'manager_support',
        'work_life_balance', 'sleep_hours', 'physical_activity_days', 'social_support_score',
        // New columns added for the Logistic Regression migration
        'vacation_days_taken', 'deadline_pressure_score', 'autonomy_score', 'stress_score',
        'phq9_score', 'gad7_score', 'uses_therapy', 'seeks_mental_health_support',
        'job_change_intention', 'ai_tools_daily',
    ];

    protected $casts = [
        'has_therapy' => 'boolean', 'seeks_professional_help' => 'boolean',
        'uses_therapy' => 'boolean', 'seeks_mental_health_support' => 'boolean',
        'job_change_intention' => 'boolean', 'ai_tools_daily' => 'boolean',
        'work_hours_per_week' => 'float', 'overtime_hours' => 'float',
        'sleep_hours' => 'float', 'screen_time_hours' => 'float',
        'deadline_pressure_score' => 'float', 'autonomy_score' => 'float', 'stress_score' => 'float',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function prediction() { return $this->hasOne(PredictionResult::class); }

    /**
     * Build the full 33-feature payload (in model-expected order) sent to
     * the ML engine, merging profile data (DemographicData) with this
     * assessment's data. See App\Support\BurnoutFeatures::SELECTED_FEATURES.
     */
    public function toMLArray(DemographicData $demo): array
    {
        $phq9 = (int) $this->phq9_score;
        $gad7 = (int) $this->gad7_score;

        $assessmentFeatures = [
            'stress_score'                => $this->stress_score,
            'gad7_score'                  => $gad7,
            'phq9_score'                  => $phq9,
            'phq9_category'               => BurnoutFeatures::phq9Category($phq9),
            'gad7_category'               => BurnoutFeatures::gad7Category($gad7),
            'work_hours_per_week'         => $this->work_hours_per_week,
            'meetings_per_day'            => $this->meetings_per_day,
            'sleep_hours_per_night'       => $this->sleep_hours,
            'job_change_intention'        => $this->job_change_intention ? 1 : 0,
            'vacation_days_taken'         => $this->vacation_days_taken,
            'seeks_mental_health_support' => $this->seeks_mental_health_support ? 1 : 0,
            'exercise_days_per_week'      => $this->physical_activity_days,
            'social_support_score'        => $this->social_support_score,
            'manager_support_score'       => $this->manager_support,
            'deadline_pressure_score'     => $this->deadline_pressure_score,
            'ai_tools_daily'              => $this->ai_tools_daily ? 1 : 0,
            'autonomy_score'              => $this->autonomy_score,
            'therapy_access'              => null, // filled from demographic below
            'uses_therapy'                => $this->uses_therapy ? 1 : 0,
            'job_satisfaction_score'      => $this->job_satisfaction,
            'work_life_balance_score'     => $this->work_life_balance,
        ];

        $payload = array_merge($demo->toMLArray(), $assessmentFeatures);
        $payload['therapy_access'] = $demo->therapy_access ? 1 : 0;

        // Order the payload exactly like SELECTED_FEATURES for clarity / safety
        // (the ML engine also re-orders defensively using this same list).
        $ordered = [];
        foreach (BurnoutFeatures::SELECTED_FEATURES as $feature) {
            $ordered[$feature] = $payload[$feature] ?? null;
        }

        return $ordered;
    }
}
