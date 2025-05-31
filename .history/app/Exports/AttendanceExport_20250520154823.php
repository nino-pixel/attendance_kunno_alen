<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $records;

    public function __construct($records)
    {
        $this->records = $records;
    }

    public function collection()
    {
        return $this->records;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Schedule',
            'Student ID',
            'First Name',
            'Last Name',
            'Course',
            'Year & Section',
            'Time In',
            'Time Out',
            'Status'
        ];
    }

    public function map($record): array
    {
        return [
            $record->date->format('M d, Y'),
            $record->schedule->subject,
            $record->student->student_id,
            $record->student->first_name,
            $record->student->last_name,
            $record->student->course,
            $record->student->year . ' - ' . $record->student->section,
            $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-',
            $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-',
            $record->status
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:J1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F8F9FA']
                ]
            ]
        ];
    }
} 