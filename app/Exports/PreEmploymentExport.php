<?php

namespace App\Exports;

use App\Models\ApplicantTrainingRequirement;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PreEmploymentExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    private ?Employee $employee = null;
    private int $rowOffset      = 5; // data starts after header block
    private int $totalRows      = 0;

    public function __construct(
        private readonly array $filters     = [],
        private readonly ?int  $employeeId  = null
    ) {
        if ($this->employeeId) {
            $this->employee = Employee::with(['position.department'])->find($this->employeeId);
        }
    }

    public function collection()
    {
        $query = ApplicantTrainingRequirement::with(['employee.position.department', 'requirement'])
            ->join('employees', 'applicant_training_requirements.employee_id', '=', 'employees.id')
            ->select('applicant_training_requirements.*')
            ->orderBy('employees.last_name')
            ->orderBy('applicant_training_requirements.requirement_id');

        if ($this->employeeId) {
            $query->where('applicant_training_requirements.employee_id', $this->employeeId);
        }

        $result = $query->get();
        $this->totalRows = $result->count();

        return $result;
    }

    public function headings(): array
    {
        if ($this->employeeId) {
            return ['#', 'Requirement', 'Submitted', 'Date Submitted', 'Verified By', 'Attachment', 'Remarks'];
        }

        return ['#', 'Employee Name', 'Department', 'Position', 'Requirement', 'Submitted', 'Date Submitted', 'Verified By', 'Remarks'];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        if ($this->employeeId) {
            return [
                $i,
                optional($row->requirement)->name,
                $row->is_submitted ? '✓ Yes' : '✗ No',
                optional($row->date_submitted)?->format('m/d/Y') ?? '—',
                $row->verified_by  ?? '—',
                $row->attachment_file_name ?? '—',
                $row->remarks      ?? '—',
            ];
        }

        return [
            $i,
            optional($row->employee)->full_name,
            optional(optional($row->employee)->position?->department)->name ?? '—',
            optional(optional($row->employee)->position)->name ?? '—',
            optional($row->requirement)->name,
            $row->is_submitted ? '✓ Yes' : '✗ No',
            optional($row->date_submitted)?->format('m/d/Y') ?? '—',
            $row->verified_by  ?? '—',
            $row->remarks      ?? '—',
        ];
    }

    public function title(): string
    {
        return $this->employeeId ? 'Requirements' : 'Pre-Employment';
    }

    public function columnWidths(): array
    {
        if ($this->employeeId) {
            return ['A' => 6, 'B' => 30, 'C' => 12, 'D' => 16, 'E' => 22, 'F' => 28, 'G' => 35];
        }

        return ['A' => 6, 'B' => 28, 'C' => 20, 'D' => 22, 'E' => 28, 'F' => 12, 'G' => 16, 'H' => 22, 'I' => 35];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastCol  = $this->employeeId ? 'G' : 'I';
        $headRow  = $this->rowOffset;
        $lastData = $headRow + $this->totalRows;

        // Header row style
        $sheet->getStyle("{$headRow}:{$headRow}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2E4A1A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Data rows – alternating background
        for ($r = $headRow + 1; $r <= $lastData; $r++) {
            $bg = ($r % 2 === 0) ? 'FFF7FAF3' : 'FFFFFFFF';
            $sheet->getStyle("A{$r}:{$lastCol}{$r}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB($bg);
        }

        // Border around data area
        if ($this->totalRows > 0) {
            $sheet->getStyle("A{$headRow}:{$lastCol}{$lastData}")->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFD0D8CA']],
                ],
            ]);
        }

        // Center columns
        $centerCols = $this->employeeId ? ['A', 'C', 'D'] : ['A', 'F', 'G'];
        foreach ($centerCols as $col) {
            $sheet->getStyle("{$col}" . ($headRow + 1) . ":{$col}{$lastData}")
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastCol = $this->employeeId ? 'G' : 'I';

                // ── Title block (rows 1-3) ────────────────────────────────────────
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'HR LEX — PRE-EMPLOYMENT REQUIREMENTS');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF2E4A1A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Sub-line: employee name (if single) or "All Employees"
                $sheet->mergeCells("A2:{$lastCol}2");
                if ($this->employee) {
                    $sub = $this->employee->full_name
                         . ' · ' . ($this->employee->position?->name ?? '—')
                         . ' · ' . ($this->employee->position?->department?->name ?? '—');
                } else {
                    $sub = 'All Employees Export';
                }
                $sheet->setCellValue('A2', $sub);
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 10, 'color' => ['argb' => 'FF555555']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Generated date
                $sheet->mergeCells("A3:{$lastCol}3");
                $sheet->setCellValue('A3', 'Generated: ' . now()->format('F d, Y  h:i A'));
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['size' => 9, 'italic' => true, 'color' => ['argb' => 'FF888888']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Empty spacer row 4
                $sheet->getRowDimension(1)->setRowHeight(22);
                $sheet->getRowDimension(2)->setRowHeight(16);
                $sheet->getRowDimension(3)->setRowHeight(14);
                $sheet->getRowDimension(4)->setRowHeight(8);
                $sheet->getRowDimension(5)->setRowHeight(20);

                // ── Summary block (if single employee) ───────────────────────────
                if ($this->employeeId && $this->totalRows > 0) {
                    $summaryRow = $this->rowOffset + $this->totalRows + 2;
                    $submitted  = collect($sheet->toArray())->slice($this->rowOffset)->filter(
                        fn ($r) => str_contains($r[2] ?? '', '✓')
                    )->count();

                    $sheet->mergeCells("A{$summaryRow}:{$lastCol}{$summaryRow}");
                    $sheet->setCellValue(
                        "A{$summaryRow}",
                        "Summary: {$submitted} of {$this->totalRows} requirements submitted"
                    );
                    $sheet->getStyle("A{$summaryRow}")->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FF2E4A1A']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFEAF3E4']],
                    ]);
                }

                // Freeze top rows + heading
                $sheet->freezePane('A' . ($this->rowOffset + 1));
            },
        ];
    }
}
