<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingInformation extends Model
{
    protected $table = 'training_informations';

    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'training_status_id',
        'remarks',
        'evaluation_remarks',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function trainingStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'training_status_id');
    }
}
