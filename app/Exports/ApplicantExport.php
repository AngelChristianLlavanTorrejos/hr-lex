<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApplicantExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    public function __construct(private readonly array $filters = []) {}

    public function query()
    {
        $query = Employee::with([
            'position.department', 'applicationStatus',
            'initialScreeningStatus', 'initialExamStatus',
            'technicalAssessmentStatus', 'finalInterviewStatus',
        ])->orderByDesc('application_date');

        if (! empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(fn($q) => $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%"));
        }

        if (! empty($this->filters['application_status_id'])) {
            $query->where('application_status_id', $this->filters['application_status_id']);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#', 'Application Date', 'Full Name', 'Position', 'Department',
            'Source', 'Contact No.', 'Email', 'Viber Account', 'MS Teams Account',
            'Initial Screening', 'Initial Exam', 'Exam Score',
            'Technical Assessment', 'Final Interview',
            'Application Status', 'Remarks',
        ];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        return [
            $i,
            optional($row->application_date)->format('m/d/Y'),
            $row->full_name,
            optional($row->position)->name,
            optional(optional($row->position)->department)->name,
            $row->source,
            $row->contact_no,
            $row->email,
            $row->viber_account,
            $row->ms_teams_account,
            optional($row->initialScreeningStatus)->name,
            optional($row->initialExamStatus)->name,
            $row->initial_exam_score,
            optional($row->technicalAssessmentStatus)->name,
            optional($row->finalInterviewStatus)->name,
            optional($row->applicationStatus)->name,
            $row->remarks,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Header row styled via AfterSheet event
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = $sheet->getHighestColumn();

                // ── Insert title block (4 rows) ──────────────────────────────
                $sheet->insertNewRowBefore(1, 4);

                // Row 1 – Report Title
                $sheet->setCellValue('A1', 'HR Lex — Applicant Tracker Report');
                $sheet->mergeCells('A1:' . $lastCol . '1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(28);

                // Row 2 – Sub-title
                $sheet->setCellValue('A2', 'Recruitment & Applicant Tracking');
                $sheet->mergeCells('A2:' . $lastCol . '2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['size' => 10, 'color' => ['rgb' => '9CAB84'], 'italic' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 3 – Generated date
                $sheet->setCellValue('A3', 'Generated: ' . now()->format('F d, Y h:i A'));
                $sheet->mergeCells('A3:' . $lastCol . '3');
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['size' => 9, 'italic' => true, 'color' => ['rgb' => 'AAAAAA']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 4 – Spacer
                $sheet->setCellValue('A4', '');
                $sheet->mergeCells('A4:' . $lastCol . '4');
                $sheet->getStyle('A4')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C5D89D']],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(4);

                // ── Header row (now row 5) ───────────────────────────────────
                $headerStyle = [
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '9CAB84']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '7A8E65']],
                    ],
                ];
                $sheet->getStyle('A5:' . $lastCol . '5')->applyFromArray($headerStyle);
                $sheet->getRowDimension(5)->setRowHeight(20);
                $sheet->freezePane('A6');

                // ── Data rows ───────────────────────────────────────────────
                $totalRows = $lastRow + 4; // shifted by 4 inserted rows
                for ($row = 6; $row <= $totalRows; $row++) {
                    $bgColor = ($row % 2 === 0) ? 'F4F8EF' : 'FFFFFF';
                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E0E8D8']],
                        ],
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                    $sheet->getRowDimension($row)->setRowHeight(16);
                }

                // ── Outer border ─────────────────────────────────────────────
                $sheet->getStyle('A1:' . $lastCol . $totalRows)->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '9CAB84']],
                    ],
                ]);

                // ── Footer row ───────────────────────────────────────────────
                $footerRow = $totalRows + 2;
                $sheet->setCellValue('A' . $footerRow, 'HR Lex © ' . date('Y') . ' — Confidential. Do not distribute without authorization.');
                $sheet->mergeCells('A' . $footerRow . ':' . $lastCol . $footerRow);
                $sheet->getStyle('A' . $footerRow)->applyFromArray([
                    'font' => ['italic' => true, 'size' => 8, 'color' => ['rgb' => '999999']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
            },
        ];
    }
}
