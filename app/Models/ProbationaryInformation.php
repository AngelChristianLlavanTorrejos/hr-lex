<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProbationaryInformation extends Model
{
    protected $table = 'probationary_informations';

    protected $fillable = [
        'employee_id',
        'hired_date',
        'immediate_supervisor',
        'payroll_bank_no',
        'sss_no',
        'philhealth_no',
        'pagibig_no',
        'tin',
        'third_month_evaluation',
        'fifth_month_evaluation',
        'regularization_date',
        'evaluation_result',
        'current_status',
        'remarks',
    ];

    protected $casts = [
        'hired_date'          => 'date',
        'regularization_date' => 'date',
    ];

    /**
     * Auto-compute regularization_date as hired_date + 6 months.
     */
    protected static function booted(): void
    {
        static::saving(function (ProbationaryInformation $record) {
            if ($record->hired_date && ! $record->isDirty('regularization_date')) {
                $record->regularization_date = \Carbon\Carbon::parse($record->hired_date)->addMonths(6);
            }
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
