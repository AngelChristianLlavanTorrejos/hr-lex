<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'application_date',
        'position_id',
        'first_name',
        'middle_name',
        'last_name',
        'source',
        'contact_no',
        'email',
        'viber_account',
        'ms_teams_account',
        'initial_screening_status_id',
        'initial_exam_status_id',
        'initial_exam_score',
        'technical_assessment_status_id',
        'final_interview_status_id',
        'application_status_id',
        'employment_status_id',
        'remarks',
        'resume_file_name',
        'resume_file_path',
    ];

    protected $casts = [
        'application_date' => 'date',
    ];

    // Accessors
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts);
    }

    // Relationships
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function initialScreeningStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'initial_screening_status_id');
    }

    public function initialExamStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'initial_exam_status_id');
    }

    public function technicalAssessmentStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'technical_assessment_status_id');
    }

    public function finalInterviewStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'final_interview_status_id');
    }

    public function applicationStatus(): BelongsTo
    {
        return $this->belongsTo(ApplicationStatus::class, 'application_status_id');
    }

    public function employmentStatus(): BelongsTo
    {
        return $this->belongsTo(EmploymentStatus::class, 'employment_status_id');
    }

    public function trainingRequirements(): HasMany
    {
        return $this->hasMany(ApplicantTrainingRequirement::class);
    }

    public function trainingInformation(): HasOne
    {
        return $this->hasOne(TrainingInformation::class);
    }

    public function onboardingRequirements(): HasMany
    {
        return $this->hasMany(ApplicantOnboardingRequirement::class);
    }

    public function probationaryInformation(): HasOne
    {
        return $this->hasOne(ProbationaryInformation::class);
    }
}
