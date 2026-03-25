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

class EmployeeExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    public function __construct(private readonly array $filters = []) {}

    public function query()
    {
        return Employee::with(['position.department', 'employmentStatus', 'probationaryInformation'])
            ->whereHas('probationaryInformation')
            ->orderBy('last_name');
    }

    public function headings(): array
    {
        return [
            '#', 'Employee ID', 'Full Name', 'Position', 'Department',
            'Employment Status', 'Date Hired', 'Immediate Supervisor',
            'Contact No.', 'Email', 'Payroll Bank', 'SSS', 'PhilHealth', 'Pag-IBIG', 'TIN',
        ];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;
        $pi = $row->probationaryInformation;

        return [
            $i,
            $row->employee_id,
            $row->full_name,
            optional($row->position)->name,
            optional(optional($row->position)->department)->name,
            optional($row->employmentStatus)->name,
            optional($pi?->hired_date)->format('m/d/Y'),
            $pi?->immediate_supervisor,
            $row->contact_no,
            $row->email,
            $pi?->payroll_bank_no,
            $pi?->sss_no,
            $pi?->philhealth_no,
            $pi?->pagibig_no,
            $pi?->tin,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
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

                $sheet->setCellValue('A1', 'HR Lex — Employee Masterlist Report');
                $sheet->mergeCells('A1:' . $lastCol . '1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->setCellValue('A2', 'Active Employee Records & Personal Information');
                $sheet->mergeCells('A2:' . $lastCol . '2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['size' => 10, 'color' => ['rgb' => '9CAB84'], 'italic' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->setCellValue('A3', 'Generated: ' . now()->format('F d, Y h:i A'));
                $sheet->mergeCells('A3:' . $lastCol . '3');
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['size' => 9, 'italic' => true, 'color' => ['rgb' => 'AAAAAA']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->setCellValue('A4', '');
                $sheet->mergeCells('A4:' . $lastCol . '4');
                $sheet->getStyle('A4')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C5D89D']],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(4);

                // ── Header row (row 5) ────────────────────────────────────────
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

                // ── Data rows ─────────────────────────────────────────────────
                $totalRows = $lastRow + 4;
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

                // ── Footer ───────────────────────────────────────────────────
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
