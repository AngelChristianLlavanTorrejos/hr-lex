<?php

namespace App\Exports;

use App\Models\ProbationaryInformation;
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

class ProbationaryExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    public function __construct(private readonly array $filters = []) {}

    public function query()
    {
        return ProbationaryInformation::with(['employee.position.department'])
            ->join('employees', 'probationary_informations.employee_id', '=', 'employees.id')
            ->select('probationary_informations.*')
            ->orderBy('employees.last_name');
    }

    public function headings(): array
    {
        return [
            '#', 'Employee Name', 'Position', 'Department',
            'Date Hired', '3rd Month Evaluation', '5th Month Evaluation',
            'Regularization Date', 'Evaluation Result', 'Current Status', 'Remarks',
        ];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        return [
            $i,
            optional($row->employee)->full_name,
            optional(optional($row->employee)->position)->name,
            optional(optional(optional($row->employee)->position)->department)->name,
            optional($row->hired_date)->format('m/d/Y'),
            $row->third_month_evaluation,
            $row->fifth_month_evaluation,
            optional($row->regularization_date)->format('m/d/Y'),
            $row->evaluation_result,
            $row->current_status,
            $row->remarks,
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

                $sheet->setCellValue('A1', 'HR Lex — Probationary Monitoring Report');
                $sheet->mergeCells('A1:' . $lastCol . '1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '434343']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->setCellValue('A2', 'Employee Probationary Evaluation & Regularization Tracking');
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
