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
    protected $timeType;

    public function __construct($records, $timeType = null)
    {
        $this->records = $records;
        $this->timeType = $timeType;
    }

    public function collection()
    {
        return $this->records;
    }

    public function headings(): array
    {
        $headings = [
            'Date',
            'Student ID',
            'First Name',
            'Last Name',
            'Course',
            'Year & Section',
        ];

        if (!$this->timeType || $this->timeType === 'time_in') {
            $headings[] = 'Time In';
        }
        if (!$this->timeType || $this->timeType === 'time_out') {
            $headings[] = 'Time Out';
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
        $lastColumn = !$this->timeType ? 'H' : 'G';
        return [
            1 => ['font' => ['bold' => true]],
            "A1:{$lastColumn}1" => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F8F9FA']
                ]
            ]
        ];
    }
} 