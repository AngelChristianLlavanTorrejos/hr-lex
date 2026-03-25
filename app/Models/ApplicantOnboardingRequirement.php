<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantOnboardingRequirement extends Model
{
    protected $fillable = [
        'employee_id',
        'start_date',
        'onboarding_task_id',
        'assigned_to',
        'is_completed',
        'completion_date',
        'onboarding_status_id',
        'remarks',
        'attachment_file_name',
        'attachment_file_path',
    ];

    protected $casts = [
        'is_completed'    => 'boolean',
        'start_date'      => 'date',
        'completion_date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function onboardingTask(): BelongsTo
    {
        return $this->belongsTo(OnboardingTask::class);
    }

    public function onboardingStatus(): BelongsTo
    {
        return $this->belongsTo(OnboardingStatus::class);
    }
}
