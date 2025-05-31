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
            'Student Name',
            'Schedule',
            'Time In',
            'Time Out',
            'Status'
        ];
    }

    public function map($record): array
    {
        $status = '';
        if ($record->time_in && $record->time_out) {
            $status = 'Complete';
        } elseif ($record->time_in) {
            $status = 'Time In';
        } else {
            $status = 'Time Out';
        }

        return [
            $record->date->format('M d, Y'),
            $record->student->name,
            $record->schedule->subject,
            $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-',
            $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-',
            $status
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:F1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FB923C']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF']]
            ]
        ];
    }
} 