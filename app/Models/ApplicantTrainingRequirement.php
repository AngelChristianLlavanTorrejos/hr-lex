<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantTrainingRequirement extends Model
{
    protected $fillable = [
        'employee_id',
        'requirement_id',
        'is_submitted',
        'date_submitted',
        'verified_by',
        'remarks',
        'attachment_file_name',
        'attachment_file_path',
    ];

    protected $casts = [
        'is_submitted'   => 'boolean',
        'date_submitted' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }
}
