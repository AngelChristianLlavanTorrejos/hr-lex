<?php

namespace App\Exports;

use App\Models\ApplicantOnboardingRequirement;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OnboardingExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    private ?int $employeeId;
    private ?Employee $employee = null;

    public function __construct(private readonly array $filters = [], ?int $employeeId = null)
    {
        $this->employeeId = $employeeId ?? ($filters['employee_id'] ?? null);

        if ($this->employeeId) {
            $this->employee = Employee::with('position.department')->find($this->employeeId);
        }
    }

    public function query()
    {
        $query = ApplicantOnboardingRequirement::with(['employee.position.department', 'onboardingTask', 'onboardingStatus']);

        if ($this->employeeId) {
            $query->where('employee_id', $this->employeeId)
                  ->orderBy('onboarding_task_id');
        } else {
            $query->join('employees', 'applicant_onboarding_requirements.employee_id', '=', 'employees.id')
                  ->select('applicant_onboarding_requirements.*')
                  ->orderBy('employees.last_name');
        }

        return $query;
    }

    public function headings(): array
    {
        if ($this->employeeId) {
            return ['#', 'Onboarding Task', 'Completed', 'Start Date', 'Completion Date', 'Assigned To', 'Status', 'Remarks', 'Attachment'];
        }

        return ['#', 'Employee Name', 'Position', 'Department', 'Onboarding Task', 'Completed', 'Start Date', 'Completion Date', 'Assigned To', 'Status', 'Remarks', 'Attachment'];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        $base = [
            $i,
            optional($row->onboardingTask)->name,
            $row->is_completed ? 'Yes' : 'No',
            optional($row->start_date)->format('m/d/Y'),
            optional($row->completion_date)->format('m/d/Y'),
            $row->assigned_to,
            optional($row->onboardingStatus)->name,
            $row->remarks,
            $row->attachment_file_name,
        ];

        if (! $this->employeeId) {
            array_splice($base, 1, 0, [
                optional($row->employee)->full_name,
                optional(optional($row->employee)->position)->name,
                optional(optional(optional($row->employee)->position)->department)->name,
            ]);
        }

        return $base;
    }

    public function styles(Worksheet $sheet): array
    {
        // Freeze header row
        $sheet->freezePane('A2');

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastCol = $sheet->getHighestColumn();

                if ($this->employee) {
                    // ── Insert title block above data rows ──
                    $sheet->insertNewRowBefore(1, 5);

                    $sheet->setCellValue('A1', 'HR Lex — Onboarding Checklist');
                    $sheet->mergeCells('A1:' . $lastCol . '1');
                    $sheet->getStyle('A1')->applyFromArray([
                        'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => '6d7c56']],
                        'alignment' => ['horizontal' => 'left'],
                    ]);

                    $sheet->setCellValue('A2', 'Employee : ' . $this->employee->full_name);
                    $sheet->setCellValue('A3', 'Position : ' . ($this->employee->position?->name ?? 'N/A'));
                    $sheet->setCellValue('A4', 'Department : ' . ($this->employee->position?->department?->name ?? 'N/A'));
                    $sheet->getStyle('A2:A4')->applyFromArray(['font' => ['bold' => true, 'size' => 10]]);

                    $sheet->setCellValue('A5', 'Generated: ' . now()->format('F d, Y h:i A'));
                    $sheet->getStyle('A5')->applyFromArray([
                        'font' => ['italic' => true, 'size' => 8.5, 'color' => ['rgb' => '888888']],
                    ]);

                    // Header row is now row 6
                    $headerRange = 'A6:' . $lastCol . '6';
                } else {
                    $headerRange = 'A1:' . $lastCol . '1';
                }

                // Style header row
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '434343'],
                    ],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                // Alternating row colors + borders for data rows
                $dataStart = $this->employee ? 7 : 2;
                $lastRow   = $sheet->getHighestRow();

                for ($row = $dataStart; $row <= $lastRow; $row++) {
                    $fill = ($row % 2 === 0) ? 'F9FBF7' : 'FFFFFF';
                    $range = 'A' . $row . ':' . $lastCol . $row;

                    $sheet->getStyle($range)->applyFromArray([
                        'fill' => [
                            'fillType'   => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => $fill],
                        ],
                        'borders' => [
                            'bottom' => ['borderStyle' => 'thin', 'color' => ['rgb' => 'E5E8E3']],
                        ],
                        'font' => ['size' => 9],
                    ]);
                }

                // Outer border for the whole table
                $tableRange = 'A' . ($this->employee ? '6' : '1') . ':' . $lastCol . $lastRow;
                $sheet->getStyle($tableRange)->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => 'medium', 'color' => ['rgb' => 'C5D89D']],
                    ],
                ]);

                if ($this->employee) {
                    $sheet->freezePane('A7');
                }
            },
        ];
    }
}
