<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $records;
    protected $timeType;
    protected $schedule;

    public function __construct($records, $timeType = null)
    {
        $this->records = $records;
        $this->timeType = $timeType;
        $this->schedule = $records->first()?->schedule;
    }

    public function collection()
    {
        return $this->records;
    }

    public function headings(): array
    {
        $headings = [
            ['Attendance Record'],
            [''],
            ['Date Generated: ' . Carbon::now()->format('F d, Y h:i A')],
            ['Schedule: ' . ($this->schedule ? $this->schedule->subject : 'All Schedules')],
            ['Type: ' . ($this->timeType ? ucfirst(str_replace('_', ' ', $this->timeType)) : 'All Records')],
            [''],
            [
                'Date',
                'Student ID',
                'First Name',
                'Last Name',
                'Course',
                'Year & Section',
            ]
        ];

        if (!$this->timeType || $this->timeType === 'time_in') {
            $headings[6][] = 'Time In';
        }
        if (!$this->timeType || $this->timeType === 'time_out') {
            $headings[6][] = 'Time Out';
        }

        return $headings;
    }

    public function map($record): array
    {
        $data = [
            $record->date->format('M d, Y'),
            $record->student->student_id,
            $record->student->first_name,
            $record->student->last_name,
            $record->student->course,
            $record->student->year . ' - ' . $record->student->section,
        ];

        if (!$this->timeType || $this->timeType === 'time_in') {
            $data[] = $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-';
        }
        if (!$this->timeType || $this->timeType === 'time_out') {
            $data[] = $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-';
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        // Title styling
        $sheet->mergeCells('A1:' . $sheet->getHighestColumn() . '1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Date Generated, Schedule and Type info styling
        $sheet->getStyle('A3:A5')->getFont()->setBold(true);

        // Column headers styling
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle('A7:' . $lastColumn . '7')->getFont()->setBold(true);
        $sheet->getStyle('A7:' . $lastColumn . '7')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E5E7EB');

        // Add borders to all cells
        $sheet->getStyle('A1:' . $lastColumn . $sheet->getHighestRow())
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Auto-size columns
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }
} 