<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DemographicData extends Model
{
    protected $table = 'demographic_data';

    protected $fillable = [
        'user_id', 'age', 'gender', 'country', 'job_role', 'seniority_level',
        'experience_years', 'years_at_company', 'company_size', 'industry',
        'work_mode', 'salary_usd', 'team_size', 'therapy_access',
    ];

    protected $casts = [
        'experience_years' => 'float',
        'years_at_company' => 'float',
        'salary_usd'       => 'integer',
        'team_size'        => 'integer',
        'therapy_access'   => 'boolean',
    ];

    public function user() { return $this->belongsTo(User::class); }

    /**
     * Profile-level ML features (13 of the 33 features used by the
     * Logistic Regression model). Merged with Assessment::toMLArray()
     * at prediction time.
     */
    public function toMLArray(): array
    {
        return [
            'age'              => $this->age ?? 30,
            'gender'           => $this->gender ?? 'Male',
            'country'          => $this->country ?? 'USA',
            'job_role'         => $this->job_role ?? 'Software Engineer',
            'seniority_level'  => $this->seniority_level ?? 'Mid',
            'years_experience' => $this->experience_years ?? 2,
            'years_at_company' => $this->years_at_company ?? 1,
            'company_size'     => $this->company_size ?? 'Mid (201-1000)',
            'industry'         => $this->industry ?? 'SaaS / Cloud',
            'work_mode'        => $this->work_mode ?? 'Hybrid',
            'salary_usd'       => $this->salary_usd ?? 60000,
            'team_size'        => $this->team_size ?? 8,
            'therapy_access'   => $this->therapy_access ? 1 : 0,
        ];
    }
}
